<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CatLaboratorio;
use App\Models\CatParametro;       // Tu modelo existente
use App\Models\CatUnidadMedida;    // Tu modelo existente
use App\Models\CatConfiguracionMuestreo; // <--- NUEVO MODELO NECESARIO
use Illuminate\Support\Facades\DB;
use App\Models\CatSectorIndustrial;
use App\Models\CatReglaSectorial;     
use App\Models\CatLimiteNormativo;    
use App\Models\CatTipoReuso;  
use App\Models\CatReglaReuso; 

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
    $query = CatParametro::with([
        'unidad', 
        'configuraciones', 
        'reglasSectoriales.sector',
        'reglasReuso.tipoReuso', 
        'limites.sector',      // <--- IMPORTANTE: Carga el nombre del sector
        'limites.tipoReuso'    // <--- IMPORTANTE: Carga el nombre del reúso
    ]);
    
    if ($request->has('busqueda') && $request->busqueda != '') {
        $query->where('nombre', 'LIKE', '%' . $request->busqueda . '%');
    }

    $parametros = $query->orderBy('id_parametro', 'desc')->paginate(15);
    
    $unidades = CatUnidadMedida::orderBy('nombre')->get(); 
    $sectores = CatSectorIndustrial::where('activo', 1)->orderBy('nombre')->get();
    
    // <--- NUEVA LISTA PARA EL SELECT
    $tiposReuso = CatTipoReuso::orderBy('id_tipo_reuso')->get(); 

    return view('admin-dsh.catalogos.parametros.index', compact('parametros', 'unidades', 'sectores', 'tiposReuso'));
}

    /**
     * Guardar nuevo parámetro (Maestro).
     */
    public function storeParametro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|in:BASICO,ESPECIFICO,TRAZA,CAMPO,BIOLOGICO,FISICO_QUIMICO,MICROBIOLOGICO',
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
            'tipo' => 'required|in:BASICO,ESPECIFICO,TRAZA,CAMPO,BIOLOGICO,FISICO_QUIMICO,MICROBIOLOGICO',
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
            'punto_monitoreo' => 'required|in:ENTRADA,SALIDA,LODO,RECEPTOR',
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


 /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE REGLAS SECTORIALES (AJAX)
    |--------------------------------------------------------------------------
    */
    

    public function storeSector(Request $request)
    {
        $request->validate([
            'id_parametro' => 'required|exists:cat_parametros,id_parametro',
            'id_sector'    => 'required|exists:cat_sectores_industriales,id_sector',
            'aplicacion'   => 'required|in:AGUA,LODO,RECEPTOR',
        ]);

        // Evitar duplicados
        $exists = CatReglaSectorial::where('id_parametro', $request->id_parametro)
                    ->where('id_sector', $request->id_sector)
                    ->where('aplicacion', $request->aplicacion)
                    ->exists();

        if($exists) {
            return response()->json(['error' => 'Esta regla sectorial ya existe.'], 422);
        }

        $regla = CatReglaSectorial::create($request->all());
        
        // Cargar la relación del sector para devolver el nombre al JS
        $regla->load('sector'); 

        return response()->json(['success' => true, 'data' => $regla]);
    }

    public function destroySector($id)
    {
        try {
            CatReglaSectorial::findOrFail($id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar.'], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE LÍMITES NORMATIVOS (AJAX) - ACTUALIZADO PARA MOTOR DE REGLAS
    |--------------------------------------------------------------------------
    */
    public function storeLimite(Request $request)
    {
        $request->validate([
            'id_parametro'       => 'required|exists:cat_parametros,id_parametro',
            'etiqueta_normativa' => 'required|string|max:50',
            'criterio'           => 'required|in:CUMPLIR_LIMITE,REPORTAR',
            'limite_min'         => 'nullable|numeric',
            'limite_max'         => 'nullable|numeric',
            // Nuevos campos del motor de reglas
            'id_matriz'          => 'nullable|integer',
            'id_destino'         => 'nullable|integer',
            'id_tipo_ptar'       => 'nullable|integer',
            'id_sector'          => 'nullable|exists:cat_sectores_industriales,id_sector',
            'id_tipo_reuso'      => 'nullable|exists:cat_tipos_reuso,id_tipo_reuso',
        ]);

        // Evitamos duplicados basándonos en la combinación exacta del contexto
        $limite = CatLimiteNormativo::updateOrCreate(
            [
                'id_parametro'  => $request->id_parametro,
                'id_matriz'     => $request->id_matriz,
                'id_destino'    => $request->id_destino,
                'id_tipo_ptar'  => $request->id_tipo_ptar,
                'id_sector'     => $request->id_sector,
                'id_tipo_reuso' => $request->id_tipo_reuso,
            ],
            [
                'etiqueta_normativa' => strtoupper($request->etiqueta_normativa),
                'criterio'           => $request->criterio,
                'limite_min'         => $request->limite_min ?? 0,
                'limite_max'         => $request->limite_max
            ]
        );

        // Cargar las relaciones para que el JS pueda mostrar los nombres en la tabla
        $limite->load(['sector', 'tipoReuso']); // Asegúrate de tener estas relaciones en tu modelo CatLimiteNormativo

        return response()->json(['success' => true, 'data' => $limite]);
    }

    public function destroyLimite($id)
    {
        try {
            CatLimiteNormativo::findOrFail($id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar.'], 500);
        }
    }

public function storeReuso(Request $request)
    {
        // 1. Validar los datos (Ahora incluye aplicacion_ptar)
        $request->validate([
            'id_parametro'  => 'required|exists:cat_parametros,id_parametro',
            'id_tipo_reuso' => 'required|exists:cat_tipos_reuso,id_tipo_reuso',
            'aplicacion_ptar' => 'required|in:AMBAS,ORDINARIA,ESPECIAL', // <--- CAMPO NUEVO
        ]);

        // 2. Validar duplicados (Incluyendo la diferenciación de planta)
        $exists = CatReglaReuso::where('id_parametro', $request->id_parametro)
                    ->where('id_tipo_reuso', $request->id_tipo_reuso)
                    ->where('aplicacion_ptar', $request->aplicacion_ptar) // <--- CAMPO NUEVO
                    ->exists();

        if($exists) {
            return response()->json(['error' => 'Esta regla de reúso ya existe para ese tipo de planta.'], 422);
        }

        // 3. Crear el registro
        $regla = CatReglaReuso::create($request->all());
        
        // Cargar relación para devolver nombre al JS
        $regla->load('tipoReuso'); 

        return response()->json(['success' => true, 'data' => $regla]);
    }

    

public function destroyReuso($id)
{
    try {
        CatReglaReuso::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Error al eliminar.'], 500);
    }
}


// ▼▼▼ ESTE MÉTODO ES EL QUE TE FALTABA ▼▼▼
    public function storeUnidad(Request $request)
    {
        $request->validate([
            'nombre'  => 'required|string|max:100',
            'simbolo' => 'required|string|max:20',
            'tipo'    => 'required|in:CAUDAL,MASA,CONCENTRACION,FISICO,BIOLOGICO,OTRO',
        ]);

        CatUnidadMedida::create([
            'nombre'  => $request->nombre,
            'simbolo' => $request->simbolo,
            'tipo'    => $request->tipo
        ]);

        return redirect()->back()->with('success', 'Unidad creada correctamente.');
    }
    
    public function updateUnidad(Request $request, $id)
    {
        $unidad = CatUnidadMedida::findOrFail($id);

        $request->validate([
            'nombre'  => 'required|string|max:100',
            'simbolo' => 'required|string|max:20',
            'tipo'    => 'required|in:CAUDAL,MASA,CONCENTRACION,FISICO,BIOLOGICO,OTRO',
        ]);

        $unidad->update([
            'nombre'  => $request->nombre,
            'simbolo' => $request->simbolo,
            'tipo'    => $request->tipo
        ]);

        return redirect()->back()->with('success', 'Unidad actualizada correctamente.');
    }


}