<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CatLaboratorio;
use App\Models\CatParametro;       // Tu modelo existente
use App\Models\CatUnidadMedida;    // Tu modelo existente
use App\Models\CatConfiguracionMuestreo; // <--- NUEVO MODELO NECESARIO
use Illuminate\Support\Facades\DB;

class DshCatalogosController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dsh.catalogos.laboratorios');
    }

    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE LABORATORIOS (Sin cambios mayores, solo optimización)
    |--------------------------------------------------------------------------
    */
    public function indexLaboratorios(Request $request)
    {
        $query = CatLaboratorio::query();
        if ($request->has('busqueda')) {
            $query->where('nombre', 'LIKE', '%' . $request->busqueda . '%')
                  ->orWhere('codigo_acreditacion', 'LIKE', '%' . $request->busqueda . '%');
        }
        $laboratorios = $query->orderBy('nombre', 'asc')->paginate(10);
        return view('admin-dsh.catalogos.laboratorios', compact('laboratorios'));
    }

   

    public function storeLaboratorio(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'codigo_acreditacion' => 'nullable|string|max:50',
        ]);
        CatLaboratorio::create($request->all());
        return redirect()->back()->with('success', 'Laboratorio agregado.');
    }

    public function updateLaboratorio(Request $request, $id)
    {
        $lab = CatLaboratorio::findOrFail($id);
        $lab->update([
            'nombre' => $request->nombre,
            'codigo_acreditacion' => $request->codigo_acreditacion,
            'activo' => $request->has('activo') ? 1 : 0
        ]);
        return redirect()->back()->with('success', 'Actualizado.');
    }

    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE PARÁMETROS Y CONFIGURACIÓN (EXPANDIDO)
    |--------------------------------------------------------------------------
    */

    /**
     * Muestra la tabla de parámetros y carga listas para los modales.
     */
   public function indexParametros(Request $request)
{
    $query = CatParametro::with(['unidad', 'configuraciones']);

    // BUSCADOR
    if ($request->has('busqueda') && $request->busqueda != '') {
        $query->where('nombre', 'LIKE', '%' . $request->busqueda . '%');
    }

    // PAGINACIÓN (15 por página)
    $parametros = $query->orderBy('id_parametro', 'desc')->paginate(15);
    
    // Listas auxiliares
    $unidades = CatUnidadMedida::orderBy('nombre')->get(); 

    // Mantener los parámetros de búsqueda en la paginación (appends)
    $parametros->appends($request->all());

    return view('admin-dsh.catalogos.parametros.index', compact('parametros', 'unidades'));
}

    /**
     * Guardar nuevo parámetro (Maestro).
     */
    public function storeParametro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|in:BASICO,ESPECIFICO,TRAZA,CAMPO',
            'id_unidad' => 'required|exists:cat_unidades_medida,id_unidad',
        ]);

        CatParametro::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'id_unidad' => $request->id_unidad
        ]);

        return redirect()->back()->with('success', 'Parámetro creado correctamente.');
    }

    /**
     * Actualizar parámetro existente (Maestro).
     */
    public function updateParametro(Request $request, $id)
    {
        $param = CatParametro::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|in:BASICO,ESPECIFICO,TRAZA,CAMPO',
            'id_unidad' => 'required|exists:cat_unidades_medida,id_unidad',
        ]);

        $param->update([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'id_unidad' => $request->id_unidad
        ]);

        return redirect()->back()->with('success', 'Parámetro actualizado.');
    }

    /**
     * Guardar una regla de configuración (Detalle - Vía AJAX).
     */
    public function storeConfig(Request $request)
    {
        // 1. Validar que los datos sean correctos
        $request->validate([
            'id_parametro' => 'required|exists:cat_parametros,id_parametro',
            'punto_monitoreo' => 'required|in:ENTRADA,SALIDA,LODO,RIO',
            'aplicacion_ptar' => 'required|in:AMBAS,ORDINARIA,ESPECIAL',
            'es_obligatorio' => 'required|boolean',
        ]);

        // 2. Validar duplicados (No permitir la misma regla dos veces)
        $exists = CatConfiguracionMuestreo::where('id_parametro', $request->id_parametro)
            ->where('punto_monitoreo', $request->punto_monitoreo)
            ->where('aplicacion_ptar', $request->aplicacion_ptar)
            ->exists();

        if($exists) {
            return response()->json(['error' => 'Esta regla ya existe.'], 422);
        }

        // 3. Crear
        $config = CatConfiguracionMuestreo::create($request->all());

        return response()->json([
            'success' => true, 
            'data' => $config
        ]);
    }

    /**
     * Eliminar una regla de configuración (Detalle - Vía AJAX).
     */
    public function destroyConfig($id)
    {
        try {
            $config = CatConfiguracionMuestreo::findOrFail($id);
            $config->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo eliminar.'], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE UNIDADES DE MEDIDA
    |--------------------------------------------------------------------------
    */
     public function indexUnidades()
    {
        $unidades = CatUnidadMedida::orderBy('nombre')->get();
        
        // ▼▼▼ DEFINIR ESTA VARIABLE ▼▼▼
        $tipos = ['CONCENTRACION', 'FISICO', 'BIOLOGICO', 'CAUDAL', 'MASA', 'OTRO'];
        
        // ▼▼▼ PASARLA EN EL COMPACT ▼▼▼
        return view('admin-dsh.catalogos.unidades', compact('unidades', 'tipos'));
    }
}