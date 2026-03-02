<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\DshProgramacionAnual;
use App\Models\Tecnicos;
use PDF; 
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionDictamenDsh;
use App\Mail\NotificacionReasignacionDsh;

class DshRevisionController extends Controller
{
    public function index(Request $request)
    {
        // AGREGAMOS 'revisor' AQUÍ
    $query = DshProgramacionAnual::with(['ptar.titular', 'revisor']) 
        ->whereIn('estado', ['ENVIADO']);


        if ($request->filled('q')) {
            $query->whereHas('ptar', function($q) use ($request) {
                $q->where('nombre_ptar', 'LIKE', "%{$request->q}%")
                  ->orWhere('codigo_dsh', 'LIKE', "%{$request->q}%");
            });
        }

        $programaciones = $query->orderBy('fecha_presentacion', 'desc')->paginate(10);

        return view('admin-dsh.revision.index', compact('programaciones'));
    }

    public function show($id)
    {
        // CORRECCIÓN: Se eliminó 'ptar.tipo' del array with() para evitar el error.
        // La vista usa 'id_tipo_ptar' directamente, así que no afecta visualmente.
        $programacion = DshProgramacionAnual::with([
            'ptar.titular',
            'ptar.gestor',
            'ptar.distrito.municipio.departamento', 
            'destinos', 
            'eventos.punto.matriz',
            'eventos.laboratorio',
            'eventos.detalles.parametro'
        ])->findOrFail($id);

        // 1. ANÁLISIS DE CUMPLIMIENTO
        $diagnostico = $this->generarDiagnostico($programacion);

        // 2. INCONSISTENCIAS REPORTADAS POR USUARIO
        $inconsistencias = DB::table('dsh_programacion_inconsistencias')
                                    ->where('id_programacion', $id)
                                    ->get();

        // 3. TÉCNICOS DISPONIBLES
        $tecnicos = Tecnicos::where('TECN_ACTIVO', 1)->get(); 

        return view('admin-dsh.revision.show', compact('programacion', 'diagnostico', 'inconsistencias', 'tecnicos'));
    }

    
    public function updateEstado(Request $request, $id)
    {
        // 1. Buscamos la programación
        $programacion = DshProgramacionAnual::findOrFail($id);

        $request->validate([
            'accion' => 'required|in:APROBAR,OBSERVAR',
            'observaciones' => 'required|string|min:10|max:2000'
        ]);

        $nuevoEstado = ($request->accion === 'APROBAR') ? 'APROBADO' : 'OBSERVADO';

        // 2. Actualizar Programación en BD
        $programacion->update([
            'estado' => $nuevoEstado,
            'observaciones_tecnicas' => $request->observaciones,
            'fecha_actualizacion' => now()
        ]);

        // 3. Guardar en Historial (Bitácora)
        DB::table('dsh_historial_revisiones')->insert([
            'id_programacion' => $id,
            'id_usuario'      => Auth::id(),
            'accion'          => $nuevoEstado, 
            'observacion_texto' => $request->observaciones,
            'numero_revision' => DB::table('dsh_historial_revisiones')->where('id_programacion', $id)->count() + 1,
            'created_at'      => now()
        ]);

        // =================================================================
        // 4. ENVÍO DE CORREO DE NOTIFICACIÓN
        // =================================================================
        try {
            // Cargamos relaciones necesarias para obtener nombres y correos
            $programacion->load('ptar.detalle', 'ptar.titular');

            // A. Definir destinatario principal (Prioridad: Contacto PTAR -> Titular)
             $emailDestino = null;
            $nombreDestinatario = 'Usuario';

            
            // Realizamos la consulta cruzando las 4 tablas necesarias
            $datosCorreo = DB::table('dsh_programaciones_anuales as prog')
                ->join('dsh_ptars as ptar', 'prog.id_ptar', '=', 'ptar.id_ptar')
                ->join('titular as tit', 'ptar.id_titular_gestiona', '=', 'tit.TITU_ID')
                ->join('usuario as usu', 'tit.USUA_CREACION', '=', 'usu.USUA_ID') // <--- Aquí está la clave
                ->where('prog.id_programacion', $id)
                ->select(
                    'usu.USUA_LOGIN as email_usuario', // El correo está aquí
                    'tit.TITU_NOMBRE as nombre_titular',
                    'ptar.nombre_ptar',
                    'ptar.codigo_dsh'
                )
                ->first();

            $emailCopia = 'apaulino@ambiente.gob.sv';

           

            // C. Verificar si hay destinatario y enviar
            if ($datosCorreo->email_usuario && filter_var($datosCorreo->email_usuario, FILTER_VALIDATE_EMAIL)) {
                
                $datosEmail = [
                    'titular'       => $datosCorreo->nombre_titular ?? null,
                    'ptar'          => $datosCorreo->nombre_ptar,
                    'codigo'        => $datosCorreo->codigo_dsh,
                    'anio'          => $programacion->anio,
                    'estado'        => $nuevoEstado, // APROBADO u OBSERVADO
                    'observaciones' => $request->observaciones
                ];
                \Log::info("DSH Mail: Intentando enviar a [{$emailDestino}] con copia a [{$emailCopia}]");

                // Enviamos el correo
                Mail::to($datosCorreo->email_usuario)
                    ->cc($emailCopia) // <--- AQUÍ VA LA COPIA
                    ->send(new NotificacionDictamenDsh($datosEmail));
            }

        } catch (\Exception $e) {
            // Si falla el correo, lo registramos en el log pero no detenemos el sistema
            \Log::error("Error enviando correo DSH: " . $e->getMessage());
        }
        // =================================================================

        $tipoMsg = ($nuevoEstado == 'APROBADO') ? 'success' : 'warning';
        $textoMsg = ($nuevoEstado == 'APROBADO') 
            ? 'Programación Aprobada y notificada por correo.' 
            : 'Programación Observada y notificada por correo.';

         return redirect()->route('admin.dsh.programacion.index')->with($tipoMsg, $textoMsg);
    }


    public function imprimirCronograma($id)
    {
        // CORRECCIÓN: Se eliminó 'ptar.tipo' aquí también.
        $prog = DshProgramacionAnual::with([
            'ptar.titular', 'ptar.gestor',
            'ptar.distrito.municipio.departamento', 
            'eventos.punto.matriz', 
            'eventos.laboratorio', 
            'eventos.detalles.parametro',
            'destinos'
        ])->findOrFail($id);

        // --- CÁLCULO DE FRECUENCIAS ---
        $idTipoNum = $prog->ptar->id_tipo_ptar ?? 1;
        
        $freqAgua  = $this->calcularFrecuencia('AGUA', $prog->caudal_operativo, $idTipoNum);
        $freqLodos = $this->calcularFrecuencia('LODO', $prog->produccion_lodos, $idTipoNum);
        
        $aplicaReceptor = $prog->destinos->contains('codigo', 'RECEPTOR');
        $freqReceptor = $aplicaReceptor 
            ? $this->calcularFrecuencia('RECEPTOR', $prog->caudal_operativo, $idTipoNum) 
            : ['txt' => 'N/A', 'num' => 0];

        // --- MAPEO DE SECTORES ---
        $idsSectores = DB::table('dsh_ptars_sectores')
            ->where('id_ptar', $prog->id_ptar)->pluck('id_sector');
            
        $sectoresNombres = DB::table('cat_sectores_industriales')
            ->whereIn('id_sector', $idsSectores)->pluck('nombre');

        $reglas = DB::table('cat_reglas_sectoriales')
            ->join('cat_sectores_industriales', 'cat_reglas_sectoriales.id_sector', '=', 'cat_sectores_industriales.id_sector')
            ->whereIn('cat_reglas_sectoriales.id_sector', $idsSectores)
            ->select('cat_reglas_sectoriales.id_parametro', 'cat_sectores_industriales.nombre as sector')
            ->get();

        $mapaParamSector = [];
        foreach($reglas as $r) {
            if (!isset($mapaParamSector[$r->id_parametro])) {
                $mapaParamSector[$r->id_parametro] = $r->sector;
            }
        }

        // --- GENERAR PDF ---
        $pdf = PDF::loadView('admin-dsh.revision.pdf_cronograma', compact(
            'prog', 
            'freqAgua', 'freqLodos', 'freqReceptor',
            'sectoresNombres', 'mapaParamSector'
        ));
        
        $pdf->setPaper('letter', 'portrait');
        return $pdf->stream("Cronograma_{$prog->anio}_{$prog->ptar->codigo_dsh}.pdf");
    }

         public function indexAprobadas(Request $request)
    {
        // Cargamos relaciones (incluyendo 'ptar' para poder acceder a sus datos)
        $query = DshProgramacionAnual::with(['ptar.titular', 'revisor', 'historial']) 
            ->where('estado', 'APROBADO');

        // 1. Filtro Año
        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        // 2. FILTRO CLASIFICACIÓN DE LA PLANTA (PTAR)
        if ($request->filled('clasificacion')) {
            // Mapeamos el valor del select a los IDs de tu base de datos (cat_tipos_ptar)
            $tipoId = match($request->clasificacion) {
                'ORDINARIA' => 1,
                'ESPECIAL' => 2,
                default => null
            };

            if ($tipoId) {
                // Filtramos sobre la tabla dsh_ptars usando la relación
                $query->whereHas('ptar', function($q) use ($tipoId) {
                    $q->where('id_tipo_ptar', $tipoId); 
                });
            }
        }

        // 3. Buscador
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('ptar', function($qPtar) use ($search) {
                $qPtar->where('nombre_ptar', 'like', "%$search%")
                      ->orWhere('codigo_dsh', 'like', "%$search%");
            });
        }

        $programaciones = $query->orderBy('fecha_actualizacion', 'desc')->paginate(15);

        $aniosDisponibles = DshProgramacionAnual::where('estado', 'APROBADO')
            ->distinct()->orderBy('anio', 'desc')->pluck('anio');

            // 🔥 AQUÍ ESTÁ EL CAMBIO: Filtramos por el Grupo 30 y que estén Activos
        $tecnicos = Tecnicos::where('GRUE_ID', 30)
                            ->where('TECN_ACTIVO', 1)
                            ->get();

        return view('admin-dsh.revision.aprobadas', compact('programaciones', 'aniosDisponibles', 'tecnicos'));
    }

    // =========================================================================
    // HELPERS PRIVADOS
    // =========================================================================

    private function calcularFrecuencia($codigoMatriz, $valor, $idTipoPtar)
    {
        $matriz = DB::table('cat_matrices_ambientales')->where('codigo', $codigoMatriz)->first();
        if (!$matriz) return ['txt' => 'N/A', 'num' => 0];

        $regla = DB::table('cat_reglas_frecuencia_global')
            ->where('id_matriz', $matriz->id_matriz)
            ->where('rango_min', '<=', $valor)
            ->where('rango_max', '>=', $valor)
            ->where(function($q) use ($idTipoPtar) {
                $q->where('id_tipo_ptar', $idTipoPtar)
                  ->orWhereNull('id_tipo_ptar');
            })
            ->first();

        return $regla 
            ? ['txt' => $regla->frecuencia_txt, 'num' => $regla->cantidad_muestreos]
            : ['txt' => 'No Definido', 'num' => 0];
    }

    private function generarDiagnostico($prog)
    {
        $idTipo = $prog->ptar->id_tipo_ptar ?? 1;

        // --- 1. CÁLCULO AGUA ---
        $freqAgua = $this->calcularFrecuencia('AGUA', $prog->caudal_operativo, $idTipo);
        
        $eventosAgua = $prog->eventos->filter(fn($e) => $e->punto->matriz->codigo == 'AGUA' && !$e->es_voluntario);
        
        $fechas = $eventosAgua->groupBy(fn($e) => substr($e->fecha_hora_programada, 0, 10));
        $campanasReales = 0;
        foreach($fechas as $grupo) {
            $tieneEnt = $grupo->contains(fn($e) => str_contains($e->punto->codigo, 'ENT'));
            $tieneSal = $grupo->contains(fn($e) => str_contains($e->punto->codigo, 'SAL'));
            if($tieneEnt && $tieneSal) $campanasReales++;
        }

        // --- 2. CÁLCULO LODOS (NUEVO) ---
        // Usamos 'produccion_lodos' para determinar la meta según la tabla cat_reglas_frecuencia_global
        $freqLodos = $this->calcularFrecuencia('LODO', $prog->produccion_lodos, $idTipo);

        // Contamos los eventos programados que sean de matriz LODO
        $realLodos = $prog->eventos->filter(fn($e) => 
            isset($e->punto->matriz) && 
            $e->punto->matriz->codigo == 'LODO' && 
            !$e->es_voluntario
        )->count();

        return [
            // Datos Agua
            'meta_agua'   => $freqAgua['num'],
            'real_agua'   => $campanasReales,
            'cumple_agua' => $campanasReales >= $freqAgua['num'],

            // Datos Lodos (Agregados para la vista)
            'meta_lodos'   => $freqLodos['num'],
            'real_lodos'   => $realLodos,
            'cumple_lodos' => $realLodos >= $freqLodos['num']
        ];
    }



    public function reasignarTecnico(Request $request, $id)
    {
        $request->validate([
            'id_tecnico' => 'required|exists:tecnico,TECN_ID',
            'motivo_reasignacion' => 'required|string|max:1000'
        ]);

        $programacion = DshProgramacionAnual::with('ptar')->findOrFail($id);
        
        $tecnicoAnterior = DB::table('tecnico')->where('TECN_ID', $programacion->id_revisor)->first();
        $tecnicoNuevo = DB::table('tecnico')->where('TECN_ID', $request->id_tecnico)->first();

        if ($programacion->id_revisor == $request->id_tecnico) {
            return back()->with('warning', 'El técnico seleccionado ya es el encargado actual.');
        }

        // 1. Ejecutamos la transacción en la Base de Datos
        // 1. Ejecutamos la transacción en la Base de Datos
        DB::transaction(function () use ($programacion, $request, $tecnicoAnterior, $tecnicoNuevo) {
            
            // 🔥 SOLUCIÓN DEFINITIVA: SQL puro para que Laravel no elimine el campo
            // Al decirle a MySQL explícitamente "fecha = fecha", desactivamos su trigger de tiempo.
            DB::update("
                UPDATE dsh_programaciones_anuales 
                SET id_revisor = ?, fecha_actualizacion = fecha_actualizacion 
                WHERE id_programacion = ?
            ", [
                $request->id_tecnico, 
                $programacion->id_programacion
            ]);


            $aliasAnterior = $tecnicoAnterior ? $tecnicoAnterior->TECN_ALIAS : 'Sin Asignar';
            $textoHistorial = "Reasignación de técnico revisor de [{$aliasAnterior}] a [{$tecnicoNuevo->TECN_ALIAS}]. Motivo: " . $request->motivo_reasignacion;

            DB::table('dsh_historial_revisiones')->insert([
                'id_programacion'   => $programacion->id_programacion,
                'id_usuario'        => Auth::id(), 
                'accion'            => 'REASIGNADO', 
                'observacion_texto' => $textoHistorial,
                'numero_revision'   => DB::table('dsh_historial_revisiones')->where('id_programacion', $programacion->id_programacion)->count() + 1,
                'created_at'        => now()
            ]);
        });

        // 2. OBTENER CORREO DEL NUEVO TÉCNICO Y ENVIAR EMAIL
        $emailEnviado = false;
        try {
            // Buscamos el correo cruzando la tabla tecnico con la tabla usuario
            $datosUsuario = DB::table('tecnico as t')
                ->join('usuario as u', 't.USUA_ID', '=', 'u.USUA_ID')
                ->where('t.TECN_ID', $request->id_tecnico)
                ->select('u.USUA_LOGIN as email', 't.TECN_ALIAS as nombre')
                ->first();

            // Verificamos que tenga un email válido
            if ($datosUsuario && filter_var($datosUsuario->email, FILTER_VALIDATE_EMAIL)) {
                
                $datosEmail = [
                    'tecnico' => $datosUsuario->nombre,
                    'ptar'    => $programacion->ptar->nombre_ptar,
                    'codigo'  => $programacion->ptar->codigo_dsh,
                    'anio'    => $programacion->anio,
                    'motivo'  => $request->motivo_reasignacion
                ];

                // Si manejas CC (Copia) por .env como antes, lo usamos
                $emailCopia = env('MAIL_CC_DSH', 'apaulino@ambiente.gob.sv');

                Mail::to($datosUsuario->email)
                    ->cc($emailCopia)
                    ->send(new NotificacionReasignacionDsh($datosEmail));

                $emailEnviado = true;
            }
        } catch (\Exception $e) {
            \Log::error("Error enviando correo de Reasignación DSH: " . $e->getMessage());
        }

        // 3. RETORNAR MENSAJE DINÁMICO
        if ($emailEnviado) {
            return back()->with('success', "Expediente reasignado exitosamente. Se notificó a {$tecnicoNuevo->TECN_ALIAS} por correo.");
        } else {
            return back()->with('success', "Expediente reasignado exitosamente, pero hubo un error al enviar el correo a {$tecnicoNuevo->TECN_ALIAS}.");
        }
    }

}