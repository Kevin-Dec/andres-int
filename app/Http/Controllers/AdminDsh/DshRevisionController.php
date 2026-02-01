<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\DshProgramacionAnual;
use App\Models\Tecnicos;
use PDF; 

class DshRevisionController extends Controller
{
    public function index(Request $request)
    {
        $query = DshProgramacionAnual::with(['ptar.titular'])
            ->whereIn('estado', ['ENVIADO', 'OBSERVADO']);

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
        $programacion = DshProgramacionAnual::findOrFail($id);

        $request->validate([
            'accion' => 'required|in:APROBAR,OBSERVAR',
            'observaciones' => 'required|string|min:10|max:2000'
        ]);

        $nuevoEstado = ($request->accion === 'APROBAR') ? 'APROBADO' : 'OBSERVADO';

        // 1. Actualizar Programación
        $programacion->update([
            'estado' => $nuevoEstado,
            'observaciones_tecnicas' => $request->observaciones,
            'id_revisor' => Auth::id(),
            'fecha_actualizacion' => now()
        ]);

        // 2. Guardar en Historial (Bitácora)
        DB::table('dsh_historial_revisiones')->insert([
            'id_programacion' => $id,
            'id_usuario'      => Auth::id(),
            'accion'          => $nuevoEstado, 
            'observacion_texto' => $request->observaciones,
            // Calculamos el número de revisión manualmente
            'numero_revision' => DB::table('dsh_historial_revisiones')->where('id_programacion', $id)->count() + 1,
            'created_at'      => now()
        ]);

        $tipoMsg = ($nuevoEstado == 'APROBADO') ? 'success' : 'warning';
        $textoMsg = ($nuevoEstado == 'APROBADO') ? 'Programación Aprobada Exitosamente.' : 'Programación Observada y devuelta al usuario.';

        return redirect()->route('admin.dsh.revision.index')->with($tipoMsg, $textoMsg);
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
        $query = DshProgramacionAnual::with(['ptar.titular'])
            ->where('estado', 'APROBADO');

        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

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

        return view('admin-dsh.revision.aprobadas', compact('programaciones', 'aniosDisponibles'));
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
        $freqAgua = $this->calcularFrecuencia('AGUA', $prog->caudal_operativo, $idTipo);
        
        $eventosAgua = $prog->eventos->filter(fn($e) => $e->punto->matriz->codigo == 'AGUA' && !$e->es_voluntario);
        
        $fechas = $eventosAgua->groupBy(fn($e) => substr($e->fecha_hora_programada, 0, 10));
        $campanasReales = 0;
        foreach($fechas as $grupo) {
            $tieneEnt = $grupo->contains(fn($e) => str_contains($e->punto->codigo, 'ENT'));
            $tieneSal = $grupo->contains(fn($e) => str_contains($e->punto->codigo, 'SAL'));
            if($tieneEnt && $tieneSal) $campanasReales++;
        }

        return [
            'meta_agua' => $freqAgua['num'],
            'real_agua' => $campanasReales,
            'cumple_agua' => $campanasReales >= $freqAgua['num']
        ];
    }
}