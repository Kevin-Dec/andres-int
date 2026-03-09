<?php

namespace App\Http\Controllers\AdminDsh;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Ptar; // Tu modelo Eloquent
use Barryvdh\DomPDF\Facade\Pdf; // Para el PDF
use Illuminate\Http\JsonResponse;
use App\Models\Proyecto;
use App\Models\DshVinculacionHistorial;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionVinculacionPtar;
use Illuminate\Support\Facades\Http; // <-- AGREGAR ESTA LÍNEA

class DshPtarController extends Controller
{
    /**
     * Listado principal (Index)
     */


public function index(Request $request)
{
    // 1. Query Base con JOINS y ALIAS CORRECTOS
    $query = DB::table('dsh_ptars')
        ->join('cat_tipos_ptar', 'dsh_ptars.id_tipo_ptar', '=', 'cat_tipos_ptar.id_tipo_ptar')
        
        // --- AQUÍ ESTÁ LA CORRECCIÓN CLAVE ---
        // Definimos 'titular as t_gestor' para el usuario que usa el sistema
        ->leftJoin('titular as t_gestor', 'dsh_ptars.id_titular_gestiona', '=', 't_gestor.TITU_ID')
        
        // Definimos 'titular as t_legal' para el dueño legal de la planta
        ->leftJoin('titular as t_legal', 'dsh_ptars.TITU_ID', '=', 't_legal.TITU_ID')
        
        // Unimos usuario basándonos en el gestor
        ->leftJoin('usuario', 't_gestor.USUA_CREACION', '=', 'usuario.USUA_ID')
        ->leftJoin('dsh_ptars_detalle', 'dsh_ptars.id_ptar', '=', 'dsh_ptars_detalle.id_ptar')
        ->select(
            'dsh_ptars.*', 
            'cat_tipos_ptar.nombre as nombre_tipo', 
            
            // Seleccionamos con los alias definidos arriba
            't_gestor.TITU_NOMBRE as nombre_gestor',        // Quien gestiona en sistema
            't_legal.TITU_NOMBRE as nombre_titular_legal',  // Dueño legal (TITU_ID)
            
            'usuario.USUA_LOGIN as email_usuario', 
            'dsh_ptars_detalle.administrador_planta'
        )
        ->whereNull('dsh_ptars.deleted_at');

    // 2. Estadísticas
    $stats = [
        'total' => DB::table('dsh_ptars')->whereNull('deleted_at')->count(),
        'vinculadas' => DB::table('dsh_ptars')->whereNotNull('id_titular_gestiona')->where('estado_gestion', 'APROBADO')->whereNull('deleted_at')->count(),
        'solicitudes' => DB::table('dsh_ptars')->whereNotNull('id_titular_gestiona')->where('estado_gestion', 'PENDIENTE')->whereNull('deleted_at')->count(),
        'libres' => DB::table('dsh_ptars')->whereNull('id_titular_gestiona')->whereNull('deleted_at')->count(),
    ];

    // 3. Filtros
    if ($request->has('filtro')) {
        if ($request->filtro == 'vinculadas') {
            $query->whereNotNull('dsh_ptars.id_titular_gestiona')->where('dsh_ptars.estado_gestion', 'APROBADO');
        } elseif ($request->filtro == 'solicitudes') {
            $query->whereNotNull('dsh_ptars.id_titular_gestiona')->where('dsh_ptars.estado_gestion', 'PENDIENTE');
        } elseif ($request->filtro == 'libres') {
            $query->whereNull('dsh_ptars.id_titular_gestiona');
        }
    }

    // 4. Buscador (Actualizado con los alias)
    if ($request->filled('busqueda')) {
        $b = $request->busqueda;
        $query->where(function($q) use ($b) {
            $q->where('dsh_ptars.codigo_dsh', 'LIKE', "%$b%")
              ->orWhere('dsh_ptars.nombre_ptar', 'LIKE', "%$b%")
              ->orWhere('t_gestor.TITU_NOMBRE', 'LIKE', "%$b%") // Busca por gestor
              ->orWhere('t_legal.TITU_NOMBRE', 'LIKE', "%$b%")  // Busca por titular legal
              ->orWhere('usuario.USUA_LOGIN', 'LIKE', "%$b%");
        });
    }

    // 5. Ejecutar Consulta
    $ptars = $query->orderBy('dsh_ptars.id_ptar', 'desc')->paginate(15);

    // 6. Mapa Lógica
    $idsPtarVisibles = $ptars->pluck('id_ptar')->toArray();
    $puntosDescarga = DB::table('dsh_puntos_descarga')
        ->whereIn('id_ptar', $idsPtarVisibles)
        ->select('id_ptar', 'nombre', 'latitud', 'longitud')
        ->get()
        ->groupBy('id_ptar');

    return view('admin-dsh.ptar.index', compact('ptars', 'stats', 'puntosDescarga'));
}



    /**
     * Ver Detalle (Show)
     */
    public function show($id)
    {
        // Usamos Eloquent para cargar la jerarquía de Distritos/Municipios fácilmente en la vista
        $ptar = Ptar::with(['titular', 'detalle', 'distrito.municipio.departamento'])
            ->where('id_ptar', $id)
            ->first();

        if (!$ptar) {
            return redirect()->route('admin.dsh.ptar.index')->with('error', 'Planta no encontrada.');
        }

        return view('admin-dsh.ptar.show', compact('ptar'));
    }

    /**
     * Importación Masiva (CSV)
     */
    public function importarCsv(Request $request)
    {
        // Configuración de servidor para cargas pesadas
        set_time_limit(0); 
        ini_set('memory_limit', '512M');

        $request->validate([
            'archivo_csv' => 'required|file',
            'tipo_planta' => 'required|in:ORD,ESP', 
        ]);

        $file = $request->file('archivo_csv');
        $esOrdinaria = $request->input('tipo_planta') === 'ORD';
        
        $tipoPrefix = $esOrdinaria ? 'PTAR-ORD-' : 'PTAR-ESP-';
        $idTipoPtar = $esOrdinaria ? 1 : 2;

        // Abrir archivo y detectar separador
        $handle = fopen($file->getPathname(), 'r');
        $linea1 = fgets($handle);
        $delimitador = (strpos($linea1, ';') !== false) ? ';' : ',';
        
        rewind($handle);
        fgetcsv($handle, 10000, $delimitador); // Saltar encabezados

        DB::beginTransaction();

        $procesados = 0;
        $actualizados = 0;
        $linea = 1;

        try {
            while (($data = fgetcsv($handle, 10000, $delimitador)) !== FALSE) {
                $linea++;
                
                // Validar columnas mínimas
                if (empty($data[0]) || empty($data[1])) continue;

                // --- 1. LECTURA Y MAPEO DE VARIABLES ---
                $correlativo = trim($data[0]);
                $nombrePtar  = $this->limpiarTexto($data[1]);

                // Variables temporales para ubicación
                $nombreDistritoCSV = ''; 
                $nombreDeptoCSV    = '';

                if ($esOrdinaria) {
                    // === LÓGICA ORDINARIAS (ORD) ===
                    $nombreDistritoCSV = $this->limpiarTexto($data[2] ?? '');
                    $nombreDeptoCSV    = $this->limpiarTexto($data[3] ?? '');
                    $adminPlanta       = $this->limpiarTexto($data[4] ?? '');
                    
                    // Coordenadas juntas (Col 5)
                    $coordsRaw = trim($data[5] ?? '');
                    $latitud = null; $longitud = null;
                    if (!empty($coordsRaw)) {
                        $parts = explode(',', $coordsRaw);
                        if (count($parts) >= 2) {
                            $latitud = floatval(trim($parts[0]));
                            $longitud = floatval(trim($parts[1]));
                        }
                    }

                    $estadoTexto = strtoupper($this->limpiarTexto($data[6] ?? ''));
                    
                    // Detalles
                    $modeloGestion   = $this->limpiarTexto($data[7] ?? '');
                    $legalidad       = $this->limpiarTexto($data[8] ?? '');
                    $titularInmueble = $this->limpiarTexto($data[9] ?? '');
                    $tecnologia      = $this->limpiarTexto($data[10] ?? '');
                    $contactoNombre  = $this->limpiarTexto($data[11] ?? '');
                    $contactoCargo   = $this->limpiarTexto($data[12] ?? '');
                    $contactoTel     = $this->limpiarTexto($data[13] ?? '');
                    $contactoEmail   = $this->limpiarTexto($data[14] ?? '');
                    $permisoAmb      = $this->limpiarTexto($data[15] ?? '');
                    $numDgaNfa       = $this->limpiarTexto($data[16] ?? '');
                    $tipoDescarga    = $this->limpiarTexto($data[19] ?? '');
                    $medioReceptor   = $this->limpiarTexto($data[20] ?? '');
                    $frecuencia      = $this->limpiarTexto($data[21] ?? '');
                    $fechaRaw        = trim($data[23] ?? '');
                    
                    $obs = $this->limpiarTexto($data[36] ?? '') . ". Nota: " . $this->limpiarTexto($data[37] ?? '');
                    
                    $tratPrimario = null; $tratSecundario = null; $tratTerciario = null;
                    $reuso = 0; $tipoReuso = null;

                } else {
                    // === LÓGICA ESPECIALES (ESP) ===
                    $nombreDeptoCSV    = $this->limpiarTexto($data[2] ?? '');
                    $nombreDistritoCSV = $this->limpiarTexto($data[3] ?? '');
                    
                    // Admin/Titular
                    $titularTemp = $this->limpiarTexto($data[4] ?? '');
                    $adminPlanta = $this->limpiarTexto($data[5] ?? '');
                    if(empty($adminPlanta)) $adminPlanta = $titularTemp;

                    $permisoAmb    = $this->limpiarTexto($data[7] ?? '');
                    $modeloGestion = $this->limpiarTexto($data[8] ?? '');
                    
                    // Coordenadas separadas
                    $latitud  = !empty($data[9]) ? floatval(str_replace(',', '.', trim($data[9]))) : null;
                    $longitud = !empty($data[10]) ? floatval(str_replace(',', '.', trim($data[10]))) : null;

                    $tratPrimario   = $this->limpiarTexto($data[11] ?? '');
                    $tratSecundario = $this->limpiarTexto($data[12] ?? '');
                    $tratTerciario  = $this->limpiarTexto($data[13] ?? '');
                    
                    $estadoTexto    = strtoupper($this->limpiarTexto($data[15] ?? ''));
                    
                    $contactoNombre = $this->limpiarTexto($data[16] ?? '');
                    $contactoTel    = $this->limpiarTexto($data[17] ?? '');
                    $contactoEmail  = $this->limpiarTexto($data[18] ?? '');
                    $contactoCargo  = ''; 

                    $tipoDescarga   = $this->limpiarTexto($data[20] ?? '');
                    $medioReceptor  = $this->limpiarTexto($data[21] ?? '');
                    
                    $reusoTxt = strtoupper(trim($data[22] ?? ''));
                    $reuso = ($reusoTxt == 'SI' || $reusoTxt == 'SÍ') ? 1 : 0;
                    $tipoReuso = $this->limpiarTexto($data[24] ?? '');
                    
                    $frecuencia = $this->limpiarTexto($data[25] ?? '');
                    $fechaRaw   = trim($data[27] ?? '');
                    
                    $tecnologia = trim("$tratPrimario $tratSecundario");
                    $numDgaNfa = ''; $legalidad = ''; $titularInmueble = '';
                    
                    $obs = $this->limpiarTexto($data[38] ?? '') . ". " . $this->limpiarTexto($data[39] ?? '');
                }

                // 2. PROCESAMIENTO DE ESTADO
                $estadoDB = 'ACTIVA';
                if (strpos($estadoTexto, 'ABANDONADA') !== false || strpos($estadoTexto, 'INACTIVA') !== false) {
                    $estadoDB = 'INACTIVA';
                } elseif (strpos($estadoTexto, 'CIERRE') !== false) {
                    $estadoDB = 'EN_CIERRE';
                }

                // 3. PROCESAMIENTO DE FECHA
                $fechaAnalisis = null;
                if (!empty($fechaRaw) && strlen($fechaRaw) > 5 && $fechaRaw != 'Sin registro') {
                    try {
                        $fechaRaw = str_replace('/', '-', $fechaRaw);
                        $fechaAnalisis = Carbon::parse($fechaRaw)->format('Y-m-d');
                    } catch (\Exception $e) {}
                }

                // 4. CÓDIGO DSH
                $codigoDsh = $tipoPrefix . str_pad($correlativo, 4, "0", STR_PAD_LEFT);

                // =================================================================
                // 5. LÓGICA DE UBICACIÓN (DISTRITO -> MUNICIPIO MTP -> DEPTO)
                // =================================================================
                $idUbicacionDB = null; // Guardará DIST_ID
                $direccionFisicaDB = "$nombreDeptoCSV, $nombreDistritoCSV"; // Valor por defecto

                if (!empty($nombreDistritoCSV)) {
                    // Consulta con JOINs para obtener la jerarquía oficial
                    $ubicacion = DB::table('distrito')
                        ->join('municipio_mtp', 'distrito.MUNI_ID', '=', 'municipio_mtp.MUNI_ID')
                        ->join('departamento', 'municipio_mtp.DEPA_ID', '=', 'departamento.DEPA_ID')
                        ->where('distrito.DIST_NOMBRE', 'LIKE', $nombreDistritoCSV)
                        ->select(
                            'distrito.DIST_ID',
                            'distrito.DIST_NOMBRE',
                            'municipio_mtp.MUNI_NOMBRE',
                            'departamento.DEPA_NOMBRE'
                        )
                        ->first();

                    if ($ubicacion) {
                        $idUbicacionDB = $ubicacion->DIST_ID;
                        
                        // Formato Oficial: "Departamento, Municipio MTP, Distrito"
                        $nomDep = mb_convert_case($ubicacion->DEPA_NOMBRE, MB_CASE_TITLE, "UTF-8");
                        $nomMun = mb_convert_case($ubicacion->MUNI_NOMBRE, MB_CASE_TITLE, "UTF-8");
                        $nomDis = mb_convert_case($ubicacion->DIST_NOMBRE, MB_CASE_TITLE, "UTF-8");
                        
                        $direccionFisicaDB = "$nomDep, $nomMun, $nomDis";
                    }
                }

                // --- 6. GUARDAR TABLA MAESTRA ---
                $ptarExistente = DB::table('dsh_ptars')->where('codigo_dsh', $codigoDsh)->first();
                $ptarId = null;

                $datosMaestros = [
                    'codigo_dsh'       => $codigoDsh,
                    'nombre_ptar'      => $nombrePtar,
                    'estado'           => $estadoDB,
                    'id_tipo_ptar'     => $idTipoPtar,
                    'latitud'          => $latitud,
                    'longitud'         => $longitud,
                    'id_municipio'     => $idUbicacionDB, // ID del Distrito
                    'direccion_fisica' => $direccionFisicaDB,  
                    'TITU_ID'          => null 
                ];

                if ($ptarExistente) {
                    DB::table('dsh_ptars')->where('id_ptar', $ptarExistente->id_ptar)->update($datosMaestros);
                    $ptarId = $ptarExistente->id_ptar;
                    $actualizados++;
                } else {
                    $datosMaestros['fecha_creacion'] = now();
                    $ptarId = DB::table('dsh_ptars')->insertGetId($datosMaestros);
                    $procesados++;
                }

                // --- 7. GUARDAR DETALLES ---
                $detalleExistente = DB::table('dsh_ptars_detalle')->where('id_ptar', $ptarId)->exists();
                
                $datosDetalle = [
                    'id_ptar'               => $ptarId,
                    'administrador_planta'  => substr($adminPlanta, 0, 250),
                    'permiso_ambiental'     => substr($permisoAmb, 0, 100),
                    'numero_dga_nfa'        => substr($numDgaNfa, 0, 100),
                    'modelo_gestion'        => substr($modeloGestion, 0, 100),
                    'legalidad_inmueble'    => substr($legalidad, 0, 250),
                    'titular_inmueble'      => substr($titularInmueble, 0, 200),
                    'tipo_tecnologia'       => substr($tecnologia, 0, 250),
                    'tratamiento_primario'  => substr($tratPrimario, 0, 250),
                    'tratamiento_secundario'=> substr($tratSecundario, 0, 250),
                    'tratamiento_terciario' => substr($tratTerciario, 0, 250),
                    'contacto_nombre'       => substr($contactoNombre, 0, 150),
                    'contacto_cargo'        => substr($contactoCargo, 0, 100),
                    'contacto_telefono'     => substr($contactoTel, 0, 100),
                    'contacto_email'        => substr($contactoEmail, 0, 150),
                    'estado_funcionamiento' => substr($estadoTexto, 0, 100),
                    'tipo_descarga'         => substr($tipoDescarga, 0, 100),
                    'nombre_medio_receptor' => substr($medioReceptor, 0, 200),
                    'frecuencia_muestreo'   => substr($frecuencia, 0, 100),
                    'fecha_ultimo_analisis' => $fechaAnalisis,
                    'observaciones'         => $obs,
                    'realiza_reuso'         => $reuso,
                    'tipo_reuso'            => substr($tipoReuso, 0, 150)
                ];

                if ($detalleExistente) {
                    DB::table('dsh_ptars_detalle')->where('id_ptar', $ptarId)->update($datosDetalle);
                } else {
                    DB::table('dsh_ptars_detalle')->insert($datosDetalle);
                }
            }

            DB::commit();
            fclose($handle);

            return redirect()->route('admin.dsh.ptar.index')
                ->with('success', "Proceso Finalizado. Nuevos: $procesados | Actualizados: $actualizados");

        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);
            return redirect()->route('admin.dsh.ptar.index')
                ->with('error', "Error en línea $linea: " . $e->getMessage());
        }
    }

    /**
     * Función auxiliar para limpieza de encoding
     */
    private function limpiarTexto($texto)
    {
        if (!$texto) return '';
        $texto = trim($texto);
        // Convierte a UTF-8 detectando si viene en ISO o UTF-8
        return mb_convert_encoding($texto, 'UTF-8', 'UTF-8, ISO-8859-1');
    }

    /**
     * Generar PDF de la Ficha Técnica
     */
    
    public function imprimirFicha($id)
    {
        // Cargamos la PTAR con su distrito
        $ptar = \App\Models\Ptar::with(['titular', 'detalle', 'distrito'])
            ->where('id_ptar', $id)
            ->first();

        if (!$ptar) return redirect()->back();

        // Obtenemos el nombre usando la relación del modelo
        // Si existe el distrito, sacamos DIST_NOMBRE, si no, 'N/A'
        $municipio = $ptar->distrito ? $ptar->distrito->DIST_NOMBRE : 'N/A';

        $pdf = \PDF::loadView('admin-dsh.ptar.pdf-ficha', compact('ptar', 'municipio'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("Ficha.pdf");
    }




    // --- Placeholders para rutas CRUD ---
    public function destroy($id) { return "Eliminar (Pendiente)"; }



    public function create()
{
    // 1. Cargar Distritos (Ubicación)
    // Usamos JOINs para obtener "Departamento - Municipio - Distrito" en una sola query rápida
    // Ajusta los nombres de tabla si usas 'dim_distrito' o 'distrito' según tu SQL
    $distritos = DB::table('distrito') // o 'dim_distrito'
        ->join('municipio_mtp', 'distrito.MUNI_ID', '=', 'municipio_mtp.MUNI_ID')
        ->join('departamento', 'municipio_mtp.DEPA_ID', '=', 'departamento.DEPA_ID')
        ->select(
            'distrito.DIST_ID', // Asegúrate que este ID es el PK correcto
            DB::raw("CONCAT(departamento.DEPA_NOMBRE, ' - ', municipio_mtp.MUNI_NOMBRE, ' - ', distrito.DIST_NOMBRE) as nombre_completo")
        )
        ->orderBy('departamento.DEPA_NOMBRE')
        ->orderBy('municipio_mtp.MUNI_NOMBRE')
        ->get();

    // Nota: NO enviamos $titulares. El select iniciará vacío y buscará por AJAX.
    return view('admin-dsh.ptar.form', compact('distritos'));
}

    // --- STORE (Guardar nuevo) ---
    // --- STORE (Guardar nuevo) ---
    public function store(Request $request)
    {
        // 1. Validaciones
        $request->validate([
            'codigo_dsh'       => 'required|unique:dsh_ptars,codigo_dsh|max:50',
            'nombre_ptar'      => 'required|string|max:200',
            'estado'           => 'required|in:ACTIVA,INACTIVA,EN_CIERRE',
            'id_tipo_ptar'     => 'required|integer',
            'id_municipio'     => 'required|integer', // Es el ID del distrito (DIST_ID)
            'TITU_ID'          => 'nullable|integer', // Titular Legal
            'id_proyecto_sea'  => 'nullable|integer',
            'latitud'          => 'nullable|numeric',
            'longitud'         => 'nullable|numeric',
            
            // VALIDACIÓN PERSONALIZADA DE EMAILS MÚLTIPLES
            'contacto_email'   => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $emails = explode(';', $value);
                    foreach ($emails as $email) {
                        $email = trim($email);
                        if (empty($email)) continue;
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $fail('El correo "'.$email.'" no tiene un formato válido.');
                        }
                    }
                },
            ],
        ], [
            'codigo_dsh.unique' => 'El Código DSH ya existe en el sistema.',
            'id_municipio.required' => 'Debe seleccionar una Ubicación Administrativa (Distrito).',
        ]);

        try {
            DB::beginTransaction();

            // 2. Guardar Maestro (dsh_ptars)
            $ptar = new Ptar();
            $ptar->codigo_dsh       = trim($request->codigo_dsh);
            $ptar->nombre_ptar      = trim($request->nombre_ptar);
            $ptar->estado           = $request->estado;
            $ptar->id_tipo_ptar     = $request->id_tipo_ptar;
            $ptar->TITU_ID          = $request->TITU_ID;
            $ptar->id_municipio     = $request->id_municipio; 
            $ptar->direccion_fisica = $request->direccion_fisica;
            $ptar->latitud          = $request->latitud;
            $ptar->longitud         = $request->longitud;
            $ptar->id_proyecto_sea  = $request->id_proyecto_sea;
            
            // Valores por defecto
            $ptar->estado_gestion   = 'SIN_ASIGNAR';
            $ptar->fecha_creacion   = now();
            
            $ptar->save();

            // 3. Guardar Detalle (dsh_ptars_detalle)
            DB::table('dsh_ptars_detalle')->insert([
                'id_ptar'               => $ptar->id_ptar,
                'contacto_nombre'       => $request->contacto_nombre,
                'contacto_telefono'     => $request->contacto_telefono,
                'contacto_email'        => $request->contacto_email, // Guarda el string con ; tal cual
                'permiso_ambiental'     => $request->permiso_ambiental,
                'nombre_medio_receptor' => $request->nombre_medio_receptor,
                'estado_funcionamiento' => $request->estado_funcionamiento,
                'observaciones'         => $request->observaciones,
            ]);

            DB::commit();

            return redirect()->route('admin.dsh.ptar.index')->with('success', 'Planta creada correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Error Store PTAR: " . $e->getMessage());
            return back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    // --- EDIT (Mostrar formulario con datos) ---
    
 public function edit($id)
{
    // 1. Buscamos la PTAR con sus relaciones clave
    // 'detalle': para datos de contacto/técnicos
    // 'titular': para obtener nombre/NIT del dueño actual
    // 'proyecto': para obtener el nombre del proyecto vinculado actualmente
    $ptar = \App\Models\Ptar::with(['detalle', 'titular', 'proyecto'])->findOrFail($id);

    // 2. Cargar catálogo de Distritos (Depto - Muni - Distrito)
    $distritos = DB::table('distrito')
        ->join('municipio_mtp', 'distrito.MUNI_ID', '=', 'municipio_mtp.MUNI_ID')
        ->join('departamento', 'municipio_mtp.DEPA_ID', '=', 'departamento.DEPA_ID')
        ->select(
            'distrito.DIST_ID',
            DB::raw("CONCAT(departamento.DEPA_NOMBRE, ' - ', municipio_mtp.MUNI_NOMBRE, ' - ', distrito.DIST_NOMBRE) as nombre_completo")
        )
        ->orderBy('departamento.DEPA_NOMBRE')
        ->orderBy('municipio_mtp.MUNI_NOMBRE')
        ->get();

    // 3. Extraer objetos individuales para pasarlos a la vista
    // Esto facilita pintar los <option selected> en los selects AJAX
    $titularActual = $ptar->titular;
    $proyectoActual = $ptar->proyecto;

    return view('admin-dsh.ptar.form', compact('ptar', 'distritos', 'titularActual', 'proyectoActual'));
}


    // --- UPDATE (Actualizar existente) ---
public function update(Request $request, $id)
    {
        $ptar = Ptar::findOrFail($id);

        // 1. Validaciones
        $request->validate([
            // Ignoramos el ID actual para permitir guardar sin cambiar el código
            'codigo_dsh'       => 'required|max:50|unique:dsh_ptars,codigo_dsh,' . $ptar->id_ptar . ',id_ptar',
            'nombre_ptar'      => 'required|string|max:200',
            'estado'           => 'required|in:ACTIVA,INACTIVA,EN_CIERRE',
            'id_tipo_ptar'     => 'required|integer',
            'id_municipio'     => 'required|integer',
            'TITU_ID'          => 'nullable|integer',
            'id_proyecto_sea'  => 'nullable|integer',
            'latitud'          => 'nullable|numeric',
            'longitud'         => 'nullable|numeric',

            // VALIDACIÓN PERSONALIZADA DE EMAILS MÚLTIPLES
            'contacto_email'   => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $emails = explode(';', $value);
                    foreach ($emails as $email) {
                        $email = trim($email);
                        if (empty($email)) continue;
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $fail('El correo "'.$email.'" no tiene un formato válido.');
                        }
                    }
                },
            ],
        ], [
            'codigo_dsh.unique' => 'El Código DSH ya está en uso por otra planta.',
            'id_municipio.required' => 'Debe seleccionar una Ubicación Administrativa (Distrito).',
        ]);

        try {
            DB::beginTransaction();

            // 2. Actualizar Maestro
            $ptar->update([
                'codigo_dsh'       => trim($request->codigo_dsh),
                'nombre_ptar'      => trim($request->nombre_ptar),
                'estado'           => $request->estado,
                'id_tipo_ptar'     => $request->id_tipo_ptar,
                'id_municipio'     => $request->id_municipio,
                'direccion_fisica' => $request->direccion_fisica,
                'latitud'          => $request->latitud,
                'longitud'         => $request->longitud,
                'TITU_ID'          => $request->TITU_ID,
                'id_proyecto_sea'  => $request->id_proyecto_sea,
            ]);

            // 3. Actualizar Detalle
            // Usamos updateOrCreate por si el registro detalle no existía (migración de datos viejos)
            $ptar->detalle()->updateOrCreate(
                ['id_ptar' => $ptar->id_ptar], 
                [
                    'contacto_nombre'       => $request->contacto_nombre,
                    'contacto_telefono'     => $request->contacto_telefono,
                    'contacto_email'        => $request->contacto_email,
                    'permiso_ambiental'     => $request->permiso_ambiental,
                    'nombre_medio_receptor' => $request->nombre_medio_receptor,
                    'estado_funcionamiento' => $request->estado_funcionamiento,
                    'observaciones'         => $request->observaciones,
                ]
            );

            DB::commit();

            return redirect()->route('admin.dsh.ptar.index')->with('success', 'Registro actualizado correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Error Update PTAR: " . $e->getMessage());
            return back()->withInput()->withErrors(['msg' => 'Error al actualizar: ' . $e->getMessage()]);
        }
    }

    

 public function buscarTitulares(Request $request)
{
    $busqueda = $request->input('q');

    if(!$busqueda || strlen($busqueda) < 3) {
        return response()->json([]);
    }

    // MAGIA AQUÍ: Agrupamos por NIT para eliminar duplicados visuales.
    // Seleccionamos MAX(TITU_ID) para obtener el registro más reciente de ese NIT.
    $resultados = \App\Models\Titular::select(
            'TITU_NIT', 
            \DB::raw('MAX(TITU_NOMBRE) as nombre_unico'), 
            \DB::raw('MAX(TITU_ID) as id_reciente')
        )
        ->where('TITU_NOMBRE', 'LIKE', "%{$busqueda}%")
        ->orWhere('TITU_NIT', 'LIKE', "%{$busqueda}%")
        ->groupBy('TITU_NIT') // Esto elimina los duplicados
        ->limit(20)
        ->get()
        ->map(function($item) {
            return [
                'id' => $item->id_reciente, // Usamos el ID más nuevo para guardar
                'text' => $item->nombre_unico . ' (NIT: ' . $item->TITU_NIT . ')',
                'nit' => $item->TITU_NIT // Pasamos el NIT por si lo necesitas en JS
            ];
        });

    return response()->json($resultados);
}

/**
 * Busca proyectos asociados a un NIT (independientemente del TITU_ID especifico)
 */
public function buscarProyectosPorNit(Request $request)
{
    $nit = $request->input('nit');

    if (!$nit) {
        return response()->json([]);
    }

    // Buscamos proyectos cuyo titular asociado tenga el NIT solicitado.
    // Seleccionamos ID, Nombre e Identificador (ej: 123-2024)
    $proyectos = Proyecto::join('titular', 'proyecto.TITU_ID', '=', 'titular.TITU_ID')
        ->where('titular.TITU_NIT', $nit)
        ->where('proyecto.PROY_ACTIVO', 1) // Opcional: solo proyectos activos
        ->select(
            'proyecto.PROY_ID', 
            'proyecto.PROY_NOMBRE',
            'proyecto.PROY_INICIALIDENTIFICADOR',
            'proyecto.PROY_IDENTIFICADOR',
            'proyecto.PROY_ANIOIDENTIFICADOR'
        )
        ->limit(1000) // Limite por seguridad
        ->get()
        ->map(function($p) {
            // Formatear identificador completo: DGA-123-2024
            $identificador = $p->PROY_INICIALIDENTIFICADOR . '' . 
                             $p->PROY_IDENTIFICADOR . '-' . 
                             $p->PROY_ANIOIDENTIFICADOR;
            
            return [
                'id' => $p->PROY_ID,
                'text' => $identificador . ' | ' . $p->PROY_NOMBRE
            ];
        });

    return response()->json($proyectos);
}





// Asegúrate de importar el modelo Tecnicos arriba: 
// use App\Models\Tecnicos;
// use Illuminate\Support\Facades\Auth;

public function procesarSolicitudPtar(Request $request)
{
    // 1. Validaciones
    $request->validate([
        'id_ptar' => 'required|exists:dsh_ptars,id_ptar',
        'accion'  => 'required|in:APROBAR,RECHAZAR',
        'motivo_rechazo' => 'required_if:accion,RECHAZAR|nullable|string|max:500'
    ]);

    $ptar = Ptar::findOrFail($request->id_ptar);

    if ($ptar->estado_gestion != 'PENDIENTE') {
        return back()->with('error', 'Esta solicitud ya fue procesada anteriormente.');
    }

    // =================================================================
    // PASO 0: OBTENER ID DEL TÉCNICO (NUEVO)
    // =================================================================
    // Buscamos quién es el técnico asociado al usuario que está logueado
    $tecnicoLogueado = \App\Models\Tecnicos::where('USUA_ID', \Illuminate\Support\Facades\Auth::id())->first();
    $idTecnico = $tecnicoLogueado ? $tecnicoLogueado->TECN_ID : null;

    // =================================================================
    // PASO 1: OBTENER DATOS DEL CORREO
    // =================================================================
    $datosCorreo = DB::table('dsh_ptars as ptar')
        ->join('titular as tit', 'ptar.id_titular_gestiona', '=', 'tit.TITU_ID')
        ->join('usuario as usu', 'tit.USUA_CREACION', '=', 'usu.USUA_ID')
        ->where('ptar.id_ptar', $ptar->id_ptar)
        ->select(
            'usu.USUA_LOGIN as email_usuario',
            'tit.TITU_NOMBRE as nombre_titular',
            'ptar.nombre_ptar'
        )
        ->first();

    $emailDestino = $datosCorreo->email_usuario ?? null;
    $nombreTitular = $datosCorreo->nombre_titular ?? 'Usuario';
    $emailCopia = 'apaulino@ambiente.gob.sv'; 

    $mensajeTecnico = '';
    $accionCorreo = '';
    $mensajeFlash = '';

    try {
        DB::beginTransaction();

        // =================================================================
        // PASO 2: LÓGICA DE APROBACIÓN / RECHAZO
        // =================================================================

        if ($request->accion == 'RECHAZAR') {
            $accionCorreo = 'RECHAZADO';
            $mensajeTecnico = $request->motivo_rechazo;

            // Historial (AGREGADO id_tecnico_asignado)
            DshVinculacionHistorial::create([
                'id_ptar'                => $ptar->id_ptar,
                'id_titular_solicitante' => $ptar->id_titular_gestiona,
                'id_tecnico_asignado'    => $idTecnico, // <--- AQUÍ SE GUARDA QUIÉN RECHAZÓ
                'fecha_solicitud'        => now(),
                'fecha_resolucion'       => now(),
                'estado_final'           => 'RECHAZADO',
                'observacion_rechazo'    => $request->motivo_rechazo,
                'visto_por_usuario'      => 0
            ]);

            // Liberar PTAR
            $ptar->id_titular_gestiona   = null;
            $ptar->calidad_representante = null;
            $ptar->estado_gestion        = 'SIN_ASIGNAR';
            $ptar->save();

            $mensajeFlash = 'Solicitud rechazada y notificada.';

        } elseif ($request->accion == 'APROBAR') {
            $accionCorreo = 'APROBADO';
            $mensajeTecnico = 'Su solicitud ha sido aprobada. Bienvenido al sistema.';

            // Historial (NUEVO BLOQUE: NECESARIO PARA EL DASHBOARD)
            // Si no creamos este registro, el dashboard no sabrá que aprobaste algo.
            DshVinculacionHistorial::create([
                'id_ptar'                => $ptar->id_ptar,
                'id_titular_solicitante' => $ptar->id_titular_gestiona,
                'id_tecnico_asignado'    => $idTecnico, // <--- AQUÍ SE GUARDA QUIÉN APROBÓ
                'fecha_solicitud'        => now(),
                'fecha_resolucion'       => now(),
                'estado_final'           => 'APROBADO',
                'observacion_rechazo'    => null,
                'visto_por_usuario'      => 0
            ]);

            $ptar->estado_gestion = 'APROBADO';
            $ptar->save();

            $mensajeFlash = 'Solicitud aprobada y notificada.';
        }

        DB::commit();

        // =================================================================
        // PASO 3: ENVÍO DE CORREO
        // =================================================================
        if ($emailDestino && filter_var($emailDestino, FILTER_VALIDATE_EMAIL)) {
            
            $datosEmail = [
                'ptar'    => $ptar->nombre_ptar,
                'titular' => $nombreTitular,
                'accion'  => $accionCorreo,
                'mensaje' => $mensajeTecnico
            ];

            try {
                \Log::info("DSH Vinculación: Enviando a [{$emailDestino}] con copia a [{$emailCopia}]");

                Mail::to($emailDestino)
                    ->cc($emailCopia)
                    ->send(new \App\Mail\NotificacionVinculacionPtar($datosEmail));
                
            } catch (\Exception $eMail) {
                \Log::error("Error enviando correo Vinculación: " . $eMail->getMessage());
                $mensajeFlash .= " (Advertencia: El cambio se guardó, pero falló el envío del correo).";
            }
        } else {
             \Log::warning("DSH Vinculación: No se encontró email para PTAR ID: " . $ptar->id_ptar);
        }

        return back()->with('success', $mensajeFlash);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Error Crítico Procesar Solicitud: " . $e->getMessage());
        return back()->with('error', 'Error crítico al procesar la solicitud. Intente nuevamente.');
    }
}




     public function solicitudesPendientes()
    {
        // Usamos Eloquent con with() para cargar las relaciones de forma eficiente.
        // gestor: Es el titular que está solicitando el acceso.
        // titularLegal: Es el dueño real de la planta (si ya está registrado).
        $solicitudes = Ptar::with(['gestor', 'titularLegal']) 
                        ->where('estado_gestion', 'PENDIENTE')
                        ->orderBy('id_ptar', 'desc')
                        ->paginate(20);

        return view('admin-dsh.ptar.solicitudes', compact('solicitudes'));
    }

     /**
     * Hace una petición POST al sistema SIMACC para solicitar/enviar datos.
     */
    public function solicitarDatosSimacc(Request $request)
    {
        // 1. URL exacta del endpoint que creaste en SIMACC
        // Cambia '/api/v1/ruta-en-simacc' por la ruta real que definiste allá
        $urlSimacc = 'https://simacc.ambiente.gob.sv/maps/finished-projects';

        // 2. Preparar los datos (Payload) que le vas a mandar a SIMACC por POST
        $payload = [
            'variable_filtro' => $request->input('filtro', 'valor_por_defecto'),
            // Puedes agregar más datos aquí si SIMACC los necesita
            // 'ptar_id' => $request->id_ptar,
        ];

        try {
            // 3. Realizar la petición POST a SIMACC
            // Si SIMACC requiere un Token de autorización, descomenta la línea del token:
            $response = Http::timeout(60)
                // ->withToken('aqui_tu_token_de_simacc_si_tiene_seguridad')
                ->post($urlSimacc, $payload);

            // 4. Evaluar la respuesta de SIMACC
            if ($response->successful()) {
                // Si la petición fue exitosa (Códigos 200-299)
                $datosSimacc = $response->json();

                // Aquí decides qué hacer: 
                // A) Retornar un JSON directo si esto lo consume tu JS (AJAX)
                return response()->json([
                    'success' => true,
                    'data'    => $datosSimacc
                ]);

                // B) O retornar a una vista con los datos
                // return view('admin-dsh.ptar.simacc_resultados', compact('datosSimacc'));
            } else {
                // Si SIMACC devolvió un error (400, 500, etc.)
                return response()->json([
                    'success' => false,
                    'message' => 'Error desde SIMACC: ' . $response->body()
                ], $response->status());
            }

        } catch (\Exception $e) {
            \Log::error("Error de conexión SEA -> SIMACC: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'No se pudo establecer conexión con SIMACC: ' . $e->getMessage()
            ], 500);
        }
    }

}