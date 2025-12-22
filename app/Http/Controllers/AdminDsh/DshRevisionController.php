<?php
namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use App\Models\ProgramacionAnual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DshRevisionController extends Controller
{


     // Agrega esta función al principio de la clase DshRevisionController
    public function index()
    {
        // Listar solo las que están en estado ENVIADO para revisar
        $programaciones = \App\Models\ProgramacionAnual::with(['ptar.titular'])
                            ->where('estado', 'ENVIADO')
                            ->orderBy('fecha_presentacion', 'asc')
                            ->paginate(15);

        return view('admin-dsh.revision.index', compact('programaciones'));
    }

    
    // Ver el detalle completo de una programación
    public function show($id)
    {
        $programacion = ProgramacionAnual::with([
            'ptar', 
            'eventos.puntoMonitoreo', 
            'eventos.parametros'
        ])->findOrFail($id);

        return view('admin-dsh.revision.show', compact('programacion'));
    }

    // Acción de Aprobar u Observar
    public function updateEstado(Request $request, $id)
    {
        $request->validate([
            'accion' => 'required|in:APROBAR,OBSERVAR',
            'observaciones' => 'required_if:accion,OBSERVAR|nullable|string'
        ]);

        $programacion = ProgramacionAnual::findOrFail($id);

        if ($request->accion === 'APROBAR') {
            $programacion->estado = 'APROBADO';
            // Aquí podrías generar el PDF de resolución automáticamente
        } else {
            $programacion->estado = 'OBSERVADO';
            $programacion->observaciones_tecnicas = $request->observaciones;
        }

        $programacion->id_revisor = Auth::id(); // Guardamos quién lo revisó
        $programacion->save();

        // Aquí podrías disparar una notificación por correo al Titular
        // Mail::to($programacion->ptar->titular->email)...

        return redirect()->route('admin-dsh.dashboard')
            ->with('success', 'La programación ha sido actualizada correctamente.');
    }
}