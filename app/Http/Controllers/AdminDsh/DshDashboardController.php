<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use App\Models\Ptar;
use App\Models\DshProgramacionAnual;
use App\Models\DshEventoMuestreo;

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
        // 1. CÁLCULO DE INDICADORES (KPIs) PARA EL DASHBOARD
        // Se utilizan para las tarjetas de la parte superior
        $stats = [
            // A. Solicitudes de vinculación de usuarios a plantas
            'pendientes_vinculacion' => Ptar::where('estado_gestion', 'PENDIENTE')->count(),

            // B. Programaciones que el usuario ya envió y esperan revisión del técnico
            'pendientes_programacion' => DshProgramacionAnual::where('estado', 'ENVIADO')->count(),

            // C. Programaciones que han sido devueltas con observaciones
            'observados' => DshProgramacionAnual::where('estado', 'OBSERVADO')->count(),

            // D. Programaciones aprobadas en el año actual (KPI de productividad anual)
            'aprobados'  => DshProgramacionAnual::where('estado', 'APROBADO')
                                                ->where('anio', date('Y'))
                                                ->count(),

            // E. Total de plantas activas en el sistema
            'ptars_activas' => Ptar::where('estado', 'ACTIVA')->count(),
        ];

        // 2. LISTA DE TAREAS PENDIENTES (Tabla principal del Dashboard)
        // Se carga 'ptar.gestor' también para evitar errores si la planta no tiene titular definido aún.
        $pendientesProgramacion = DshProgramacionAnual::with(['ptar.titular', 'ptar.gestor'])
            ->where('estado', 'ENVIADO')
            ->orderBy('fecha_presentacion', 'asc') // FIFO: Lo más antiguo aparece primero para atenderlo antes
            ->paginate(10);

        // 3. RETORNO DE LA VISTA
        return view('admin-dsh.dashboard', compact('stats', 'pendientesProgramacion'));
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


}