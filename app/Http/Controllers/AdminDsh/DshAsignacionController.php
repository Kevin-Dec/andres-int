<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Dsh\GoogleAgendaService;
use App\Models\Tecnicos;
use App\Models\DshProgramacionAnual;
use App\Models\DshEventoMuestreo;

class DshAsignacionController extends Controller
{
    protected $agendaService;

    public function __construct(GoogleAgendaService $agendaService)
    {
        $this->agendaService = $agendaService;
    }

    // --- VISTA DE LOGÍSTICA ---
    public function indexLogistica($id)
    {
        $programacion = DshProgramacionAnual::with([
            'ptar.titular',
            'eventos.tecnico.usuarios',
            'eventos.laboratorio',
            'eventos.punto.matriz'
        ])->findOrFail($id);

        // Agrupación por fecha
        $eventosAgrupados = $programacion->eventos
            ->sortBy('fecha_hora_programada')
            ->groupBy(function($evento) {
                return $evento->fecha_hora_programada->format('Y-m-d');
            });

        // --- CAMBIO AQUÍ ---
        // Filtramos para obtener solo técnicos activos y del GRUPO 30
        $tecnicos = Tecnicos::with('usuarios')
            ->where('TECN_ACTIVO', 1)
            ->whereHas('usuarios', function($query) {
                // Asumiendo que GRUE_ID está en la tabla de usuarios (roles)
                $query->where('GRUE_ID', 30);
            })
            // NOTA: Si GRUE_ID está directamente en la tabla 'tecnico', 
            // cambia lo de arriba por: ->where('GRUE_ID', 30)
            ->get();

        return view('admin-dsh.revision.asignacion', compact('programacion', 'eventosAgrupados', 'tecnicos'));
    }

    // --- ACCIÓN DE ASIGNAR (POR FECHA) ---
    public function asignarTecnico(Request $request)
    {
        $request->validate([
            'programacion_id' => 'required|exists:dsh_programaciones_anuales,id_programacion',
            'fecha'           => 'required|date',
            'tecnico_id'      => 'required|exists:tecnico,TECN_ID',
        ]);

        // Llamamos al servicio pasando la fecha y la programación
        $resultado = $this->agendaService->agruparYAsignar(
            $request->programacion_id, 
            $request->fecha, 
            $request->tecnico_id
        );

        if ($resultado['success']) {
            return back()->with('success', $resultado['message']);
        } else {
            return back()->with('error', $resultado['message']);
        }
    }

        // --- ACCIÓN MASIVA ---
    public function sincronizarTodo()
    {
        $resultado = $this->agendaService->sincronizarMasivo();

        if ($resultado['success']) {
            return back()->with('success', $resultado['message']);
        } else {
            return back()->with('error', $resultado['message']);
        }
    }

}