<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use App\Models\Ptar;
use App\Models\DshProgramacionAnual;
use App\Models\DshEventoMuestreo;
use Illuminate\Http\Request; // <--- AGREGAR ESTA LÍNEA OBLIGATORIAMENTE
use Illuminate\Support\Facades\DB; 
use App\Models\DshHistorialRevisiones;

class DshDashboardController extends Controller
{
    /**
     * Muestra el panel principal del módulo DSH con estadísticas y tareas pendientes.
     */
    /**
     * Muestra el panel principal del módulo DSH con estadísticas y tareas pendientes.
     */
    

 


public function index()
{
    $anioActual = now()->year;

    // 1. KPIs
    $stats = [
        'pendientes_vinculacion'  => Ptar::where('estado_gestion', 'PENDIENTE')->count(),
        'pendientes_programacion' => DshProgramacionAnual::where('estado', 'ENVIADO')->count(),
        'observados'              => DshProgramacionAnual::where('estado', 'OBSERVADO')->count(),
        'aprobados'               => DshProgramacionAnual::where('estado', 'APROBADO')->where('anio', $anioActual)->count(),
        'ptars_activas'           => Ptar::where('estado', 'ACTIVA')->count(),
    ];

    // 2. BANDEJA
    $pendientesProgramacion = DshProgramacionAnual::with([
            'ptar.titular', 
            'ptar.gestor', 
            'revisor' // <--- AGREGAMOS ESTO para traer los datos del modelo Tecnicos
        ])
        ->where('estado', 'ENVIADO')
        ->orderBy('fecha_presentacion', 'asc')
        ->paginate(10);
        

    // 3. CARGA VINCULACIONES
    $cargaVinculaciones = \Illuminate\Support\Facades\DB::table('tecnico as t')
        ->leftJoin('dsh_vinculacion_historial as h', function($join) {
            $join->on('t.TECN_ID', '=', 'h.id_tecnico_asignado')
                 ->whereMonth('h.fecha_solicitud', now()->month)
                 ->whereYear('h.fecha_solicitud', now()->year);
        })
        ->selectRaw('
            t.TECN_ID,  -- <<--- AGREGADO AQUÍ
            t.TECN_ALIAS,
            t.dsh_tipo_asignacion,
            COUNT(h.id_historial) as total,
            SUM(CASE WHEN h.estado_final = "APROBADO" THEN 1 ELSE 0 END) as aprobadas,
            SUM(CASE WHEN h.estado_final = "RECHAZADO" THEN 1 ELSE 0 END) as rechazadas
        ')
        ->where('t.GRUE_ID', 30)
        ->where('t.TECN_ACTIVO', 1)
        ->whereIn('t.dsh_tipo_asignacion', ['ESPECIAL', 'ORDINARIA', 'AMBAS']) 
        ->groupBy('t.TECN_ID', 't.TECN_ALIAS', 't.dsh_tipo_asignacion')
        ->orderByDesc('total')
        ->get();

    // 4. CARGA REVISIONES (ASIGNACIÓN ANUAL)
    $cargaRevisiones = \Illuminate\Support\Facades\DB::table('tecnico as t')
        ->leftJoin('dsh_programaciones_anuales as p', function($join) use ($anioActual) {
            $join->on('t.TECN_ID', '=', 'p.id_revisor')
                 ->where('p.anio', '=', $anioActual);
        })
        ->selectRaw('
            t.TECN_ID, -- <<--- AGREGADO AQUÍ (Esto solucionará el error)
            t.TECN_ALIAS,
            t.dsh_tipo_asignacion,
            COUNT(p.id_programacion) as total,
            SUM(CASE WHEN p.estado = "APROBADO" THEN 1 ELSE 0 END) as aprobadas,
            SUM(CASE WHEN p.estado = "OBSERVADO" THEN 1 ELSE 0 END) as observadas,
            SUM(CASE WHEN p.estado = "ENVIADO" THEN 1 ELSE 0 END) as pendientes,
            SUM(CASE WHEN p.estado = "BORRADOR" THEN 1 ELSE 0 END) as borradores
        ')
        ->where('t.GRUE_ID', 30)
        ->where('t.TECN_ACTIVO', 1)
        ->whereIn('t.dsh_tipo_asignacion', ['ESPECIAL', 'ORDINARIA', 'AMBAS'])
        ->groupBy('t.TECN_ID', 't.TECN_ALIAS', 't.dsh_tipo_asignacion')
        ->orderByDesc('total')
        ->get();



    return view('admin-dsh.dashboard', compact(
        'stats', 
        'pendientesProgramacion', 
        'cargaVinculaciones', 
        'cargaRevisiones'
    ));
}





    public function indexCalendario()
{
    return view('admin-dsh.calendario.index');
}

   public function getEventosJson()
    {
        // 1. Obtener todos los eventos aprobados con sus relaciones necesarias
        $eventos = \App\Models\DshEventoMuestreo::with([
                'programacion.ptar', 
                'tecnico.usuarios',
                'laboratorio'
            ])
            ->whereHas('programacion', function($q){
                $q->where('estado', 'APROBADO'); // Solo mostramos lo oficial
            })
            ->get();

        // 2. Agrupamos por (Programación + Día)
        // Esto evita que salgan 5 eventos separados para una misma visita a una planta
        $eventosAgrupados = $eventos->groupBy(function($evt) {
            return $evt->id_programacion . '_' . $evt->fecha_hora_programada->format('Y-m-d');
        });

        $dataCalendario = [];

        // 3. Recorremos los grupos para crear los bloques del calendario
        foreach($eventosAgrupados as $grupo) {
            // Tomamos el primer evento como representante del grupo
            $evento = $grupo->first();
            $ptar = $evento->programacion->ptar;
            $tecnico = $evento->tecnico;
            
            // --- LÓGICA DE ESTADO Y COLOR ---
            $color = '#6c757d'; // Gris (Por defecto: Pendiente)
            $estado = 'Pendiente de Asignar';
            
            // Si tiene técnico asignado, cambia a Verde
            if ($evento->id_tecnico_asignado && $tecnico) {
                $color = '#2fb344'; // Verde (Sincronizado)
                $estado = $tecnico->usuarios->USUA_NOMBRE ?? 'Técnico Asignado';
            }

            // --- CONSTRUCCIÓN DEL OBJETO JSON ---
            $dataCalendario[] = [
                'id' => $evento->google_event_id ?? $evento->id_evento, // ID único
                
                // Título completo (El frontend cortará solo el código, el tooltip mostrará todo)
                'title' => ($ptar->codigo_dsh ?? 'S/C') . ' - ' . ($ptar->nombre_ptar ?? 'Sin Nombre'),
                
                // Fecha en formato ISO 8601 (Estándar Web)
                'start' => $evento->fecha_hora_programada->toIso8601String(),
                
                // Estilos visuales
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff', // Texto blanco para contraste
                
                // --- RUTA DE REDIRECCIÓN (CLIC) ---
                // Al hacer clic, lleva a la vista de logística de esa programación específica
                'url' => route('admin.dsh.asignacion.index', $evento->id_programacion), 

                // Datos extra para el Tooltip (Tippy.js)
                'extendedProps' => [
                    'inspector' => $estado,
                    'actividades' => $grupo->count() . ' punto(s) de muestreo',
                    'laboratorio' => $evento->laboratorio->nombre_laboratorio ?? 'Laboratorio Externo'
                ]
            ];
        }

        return response()->json($dataCalendario);
    }


   public function obtenerAsignacionesTecnico(Request $request)
    {
        $idTecnico = $request->id_tecnico;
        $anio = now()->year;

        // Usamos Eloquent para traer la PTAR y el Historial anidado
        $asignaciones = DshProgramacionAnual::with([
                'ptar:id_ptar,nombre_ptar,codigo_dsh', // Solo campos necesarios
                'historial' => function($q) {
                    $q->orderBy('created_at', 'desc'); // Lo más reciente primero
                }
            ])
            ->where('id_revisor', $idTecnico)
            ->where('anio', $anio)
            ->get();

        return response()->json($asignaciones);
    }


}