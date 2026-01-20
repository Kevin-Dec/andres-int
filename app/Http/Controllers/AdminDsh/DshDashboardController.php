<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use App\Models\Ptar;
use App\Models\DshProgramacionAnual;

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
}