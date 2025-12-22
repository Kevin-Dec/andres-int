<?php
namespace App\Http\Controllers\AdminDsh;
use App\Http\Controllers\Controller;
use App\Models\ProgramacionAnual;
use App\Models\Ptar;

class DshDashboardController extends Controller
{
    public function index()
    {
        // KPIs para el admin
        $stats = [
            'pendientes' => ProgramacionAnual::where('estado', 'ENVIADO')->count(),
            'observados' => ProgramacionAnual::where('estado', 'OBSERVADO')->count(),
            'aprobados'  => ProgramacionAnual::where('estado', 'APROBADO')->where('anio', date('Y'))->count(),
            'ptars_activas' => Ptar::where('estado', 'ACTIVA')->count(),
        ];

        // Lista de tareas pendientes (Las que están ENVIADO)
        $pendientes = ProgramacionAnual::with(['ptar.titular'])
                        ->where('estado', 'ENVIADO')
                        ->orderBy('fecha_presentacion', 'asc')
                        ->paginate(10);

        return view('admin-dsh.dashboard', compact('stats', 'pendientes'));
    }
}