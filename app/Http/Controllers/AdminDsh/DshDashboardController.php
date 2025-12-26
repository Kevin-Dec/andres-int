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
    public function index()
    {
        // 1. CÁLCULO DE INDICADORES (KPIs) PARA EL DASHBOARD
        $stats = [
            // A. Solicitudes de VINCULACIÓN de plantas pendientes de aprobar
            'pendientes_vinculacion' => Ptar::where('estado_gestion', 'PENDIENTE')->count(),

            // B. Programaciones ANUALES de muestreo pendientes de revisar
            'pendientes_programacion' => DshProgramacionAnual::where('estado', 'ENVIADO')->count(),

            // C. Programaciones que han sido devueltas con observaciones
            'observados' => DshProgramacionAnual::where('estado', 'OBSERVADO')->count(),

            // D. Programaciones aprobadas en el año actual
            'aprobados'  => DshProgramacionAnual::where('estado', 'APROBADO')->where('anio', date('Y'))->count(),

            // E. Total de plantas de tratamiento activas en el inventario
            'ptars_activas' => Ptar::where('estado', 'ACTIVA')->count(),
        ];

        // 2. LISTA DE TAREAS PENDIENTES (Programaciones que necesitan revisión)
        $pendientesProgramacion = DshProgramacionAnual::with(['ptar.titular'])
                                    ->where('estado', 'ENVIADO')
                                    ->orderBy('fecha_presentacion', 'asc')
                                    ->paginate(10);

        // 3. RETORNO DE LA VISTA
        // Pasamos las estadísticas y la lista de tareas pendientes a la vista
        return view('admin-dsh.dashboard', compact('stats', 'pendientesProgramacion'));
    }
}