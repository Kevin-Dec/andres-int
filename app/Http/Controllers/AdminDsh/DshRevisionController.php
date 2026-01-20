<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DshProgramacionAnual;
use App\Services\Dsh\CumplimientoService;
use Illuminate\Support\Facades\Auth;
use PDF; // Asumiendo dompdf instalado

class DshRevisionController extends Controller
{
    protected $cumplimientoService;

    public function __construct(CumplimientoService $service)
    {
        $this->cumplimientoService = $service;
    }

    /**
     * Bandeja de entrada (Listado)
     */
    public function index(Request $request)
    {
        // Listar solo lo que NO sea borrador
        $programaciones = DshProgramacionAnual::with(['ptar.titular'])
            ->where('estado', '!=', 'BORRADOR')
            ->orderBy('fecha_presentacion', 'desc')
            ->paginate(10);

        return view('admin-dsh.revision.index', compact('programaciones'));
    }

    /**
     * Dashboard de Revisión (Mesa de Control)
     */
     public function show($id)
    {
        // 1. Cargar la programación con todas las relaciones necesarias
        // para la vista y para el servicio de análisis.
        $programacion = DshProgramacionAnual::with([
            // Datos del Titular y Gestor
            'ptar.titular',
            'ptar.gestor',
            
            // CORRECCIÓN AQUÍ: Usamos 'distrito', no 'distritoRel'
            // Cadena: Ptar -> Distrito -> MunicipioMTP -> Departamento
            'ptar.distrito.municipio.departamento', 
            
            // Datos de Eventos para el cronograma y validación
            'eventos.punto.matriz',       // Para saber si es Agua, Lodo o Receptor
            'eventos.laboratorio',        // Para mostrar quién analiza
            'eventos.detalles.parametro'  // Para verificar qué se mide
        ])->findOrFail($id);

        // 2. Ejecutar el "Asistente de Cumplimiento" (Servicio)
        // Esto genera las alertas rojas/amarillas si faltan muestreos
        $diagnostico = $this->cumplimientoService->analizarCumplimiento($programacion);

        // 3. Retornar la vista de revisión
        return view('admin-dsh.revision.show', compact('programacion', 'diagnostico'));
    }

    /**
     * Acción de Dictaminar (Guardar decisión)
     */
    public function updateEstado(Request $request, $id)
    {
        $programacion = DshProgramacionAnual::findOrFail($id);

        // Validaciones
        $request->validate([
            'accion' => 'required|in:APROBAR,OBSERVAR',
            'observaciones' => 'required|string|min:10|max:1000' // Siempre obligatorio
        ], [
            'observaciones.required' => 'Es obligatorio ingresar las observaciones técnicas para justificar el dictamen.'
        ]);

        // Lógica de Estado
        $nuevoEstado = ($request->accion === 'APROBAR') ? 'APROBADO' : 'OBSERVADO';

        // Actualizar BD
        $programacion->update([
            'estado' => $nuevoEstado,
            'observaciones_tecnicas' => $request->observaciones,
            'id_revisor' => Auth::id(),
            // fecha_actualizacion se pone sola por MySQL timestamp
        ]);

        // TODO: Aquí iría la lógica de enviar correo al usuario (Mail::to...)

        $mensaje = ($nuevoEstado == 'APROBADO') 
            ? 'La programación ha sido aprobada oficialmente.' 
            : 'La programación ha sido devuelta al usuario con observaciones.';

        return redirect()->route('admin.dsh.programacion.index')
            ->with('success', $mensaje);
    }

    /**
     * Método auxiliar para imprimir el PDF dentro del iframe
     * (Reutiliza la lógica de tu función imprimirCronograma anterior)
     */
    public function verPdf($id)
    {
        // Aquí copias tu lógica de imprimirCronograma, o llamas a un Helper que la tenga
        // ... Lógica de PDF ...
        // return $pdf->stream();
        
        // *Para propósitos de este ejemplo, asumo que tienes una ruta 'imprimir' separada
        // o puedes redirigir a la ruta existente de impresión si la tienes pública/admin.*
        return redirect()->action([DshPtarController::class, 'imprimirCronograma'], ['id' => $id]);
    }

    /**
     * Genera el PDF del Cronograma Oficial para visualización en el iframe.
     */
    public function imprimirCronograma($id)
    {
        // 1. CARGAR DATOS
        $prog = DshProgramacionAnual::with([
            'ptar.titular', 'ptar.gestor', 
            'ptar.distrito.municipio.departamento', 
            'eventos.punto.matriz', 
            'eventos.laboratorio', 
            'eventos.detalles.parametro',
            'destinos'
        ])->findOrFail($id);

        // 2. CALCULAR FRECUENCIAS
        $idTipoNum = $prog->ptar->id_tipo_ptar ?? 1;
        
        $calcularFreq = function($matriz, $valor) use ($idTipoNum) {
            // Lógica para buscar en cat_reglas_frecuencia_global
            // id_matriz: 1=AGUA/RECEPTOR, 2=LODO
            $idMatrizDb = ($matriz == 'AGUA' || $matriz == 'RECEPTOR') ? 1 : 2;
            
            $regla = \Illuminate\Support\Facades\DB::table('cat_reglas_frecuencia_global')
                ->where('id_matriz', $idMatrizDb)
                ->where(function($q) use ($idTipoNum) {
                    $q->where('id_tipo_ptar', $idTipoNum)->orWhereNull('id_tipo_ptar');
                })
                ->where('rango_min', '<=', $valor)
                ->where('rango_max', '>=', $valor)
                ->first();
            
            return $regla 
                ? ['txt' => $regla->frecuencia_txt, 'num' => $regla->cantidad_muestreos] 
                : ['txt' => 'N/A', 'num' => 0];
        };

        $freqAgua = $calcularFreq('AGUA', $prog->caudal_operativo);
        $freqLodos = $calcularFreq('LODO', $prog->produccion_lodos);
        
        $aplicaReceptor = $prog->destinos->contains('codigo', 'RECEPTOR');
        $freqReceptor = $aplicaReceptor ? $calcularFreq('RECEPTOR', $prog->caudal_operativo) : ['txt' => 'N/A', 'num' => 0];

        // 3. MAPEO SECTORIAL
        $idsSectores = \Illuminate\Support\Facades\DB::table('dsh_ptars_sectores')
            ->where('id_ptar', $prog->id_ptar)->pluck('id_sector');
            
        $sectoresNombres = \Illuminate\Support\Facades\DB::table('cat_sectores_industriales')
            ->whereIn('id_sector', $idsSectores)->pluck('nombre');

        $reglasSectoriales = \Illuminate\Support\Facades\DB::table('cat_reglas_sectoriales')
            ->join('cat_sectores_industriales', 'cat_reglas_sectoriales.id_sector', '=', 'cat_sectores_industriales.id_sector')
            ->whereIn('cat_reglas_sectoriales.id_sector', $idsSectores)
            ->select('cat_reglas_sectoriales.id_parametro', 'cat_sectores_industriales.nombre as sector')
            ->get();

        $mapaParamSector = [];
        foreach($reglasSectoriales as $r) {
            if (!isset($mapaParamSector[$r->id_parametro])) {
                $mapaParamSector[$r->id_parametro] = $r->sector;
            }
        }

        // 4. GENERAR PDF (Apuntando a la carpeta REVISION)
        $pdf = \PDF::loadView('admin-dsh.revision.pdf_cronograma', compact(
            'prog', 
            'freqAgua', 'freqLodos', 'freqReceptor',
            'sectoresNombres', 'mapaParamSector'
        ));
        
        $pdf->setPaper('letter', 'portrait');

        return $pdf->stream('Cronograma.pdf');
    }


/**
     * Muestra el historial de todas las programaciones con estado APROBADO.
     * Permite filtrar por año y buscar por texto.
     */
    public function indexAprobadas(Request $request)
    {
        // 1. Iniciar consulta base: Solo APROBADOS, cargando relaciones
        $query = DshProgramacionAnual::with(['ptar.titular', 'ptar.gestor'])
            ->where('estado', 'APROBADO');

        // 2. Filtro por Año (Select)
        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        // 3. Búsqueda por Texto (Nombre PTAR o Código)
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('ptar', function($qPtar) use ($search) {
                $qPtar->where('nombre_ptar', 'like', "%$search%")
                      ->orWhere('codigo_dsh', 'like', "%$search%");
            });
        }

        // 4. Obtener resultados paginados (Ordenados por fecha de aprobación descendente)
        $programaciones = $query->orderBy('fecha_actualizacion', 'desc')
                                ->paginate(15);

        // 5. Obtener lista de años disponibles para el filtro
        $aniosDisponibles = DshProgramacionAnual::where('estado', 'APROBADO')
                                ->distinct()
                                ->orderBy('anio', 'desc')
                                ->pluck('anio');

        return view('admin-dsh.revision.aprobadas', compact('programaciones', 'aniosDisponibles'));
    }

}