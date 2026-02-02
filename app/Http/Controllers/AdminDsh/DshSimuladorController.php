<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CatParametro;
use App\Models\CatSectorIndustrial;
use App\Models\CatTipoReuso;

class DshSimuladorController extends Controller
{
    public function index()
    {
        $sectores = CatSectorIndustrial::where('activo', 1)->orderBy('nombre')->get();
        $tiposReuso = CatTipoReuso::all();
        return view('admin-dsh.simulador.index', compact('sectores', 'tiposReuso'));
    }

    
 public function calcular(Request $request)
    {
        // 1. OBTENER INPUTS
        $tipoPtar = $request->tipo_ptar; // 'ORDINARIA' o 'ESPECIAL'
        $sectoresSeleccionados = $request->sectores ?? []; 
        $destinos = $request->destinos ?? []; 
        $tiposReusoSeleccionados = $request->tipos_reuso ?? []; 

        // 2. INICIALIZAR ESTRUCTURA
        $grupos = [
            'ENTRADA' => [
                'Obligatorios' => collect(), 
                'Opcionales' => collect()
            ],
            'SALIDA' => [
                'Básicos Generales' => collect(), 
                'Por sector' => collect(), 
                'Reúso de Agua' => collect(),
                'Sugeridos' => collect()
            ],
            'LODO' => [
                'Físico-Químicos' => collect(), 
                'Microbiológicos' => collect(),
                'Por sector' => collect(),
                'Biosólidos (Reúso)' => collect(),
                'Sugeridos' => collect()
            ],
            'RECEPTOR' => [
                'Aguas Arriba' => collect(), 
                'Aguas Abajo' => collect(),
                'Sugeridos' => collect()
            ],
        ];

        // 3. PROCESAR REGLAS BASE (Configuración Muestreo)
        $configuraciones = \App\Models\CatConfiguracionMuestreo::with('parametro.unidad')->get();
        
        foreach($configuraciones as $cfg) {
            if (!$cfg->parametro || !$this->aplicaATipoPtar($cfg->aplicacion_ptar, $tipoPtar)) continue;
            
            if ($cfg->punto_monitoreo == 'ENTRADA') {
                $subgrupo = $cfg->es_obligatorio ? 'Obligatorios' : 'Opcionales';
                $this->agregarEnSubgrupo($grupos['ENTRADA'][$subgrupo], $cfg->parametro, 'Normativa Base');
            }
            elseif ($cfg->punto_monitoreo == 'SALIDA') {
                if ($cfg->es_obligatorio) {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Básicos Generales'], $cfg->parametro, 'Normativa Base');
                } else {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)');
                }
            }
            elseif ($cfg->punto_monitoreo == 'LODO') {
                if ($cfg->es_obligatorio) {
                    $subgrupoLodo = $cfg->parametro->tipo == 'MICROBIOLOGICO' ? 'Microbiológicos' : 'Físico-Químicos';
                    $this->agregarEnSubgrupo($grupos['LODO'][$subgrupoLodo], $cfg->parametro, 'Normativa Base');
                } else {
                    $this->agregarEnSubgrupo($grupos['LODO']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)');
                }
            }
            elseif ($cfg->punto_monitoreo == 'RECEPTOR' && in_array('RECEPTOR', $destinos)) {
                if ($cfg->es_obligatorio) {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Arriba'], $cfg->parametro, 'Normativa Base');
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Abajo'], $cfg->parametro, 'Normativa Base');
                } else {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)');
                }
            }
        }

        // --- B. SECTORES (Solo Especiales) ---
        if ($tipoPtar === 'ESPECIAL' && count($sectoresSeleccionados) > 0) {
            $reglasSector = \App\Models\CatReglaSectorial::whereIn('id_sector', $sectoresSeleccionados)->with('parametro.unidad')->get();
            foreach($reglasSector as $rs) {
                if (!$rs->parametro) continue;

                if ($rs->aplicacion === 'AGUA') {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Por sector'], $rs->parametro, 'Sector Industrial');
                    $this->quitarDeSugeridos($grupos['SALIDA'], $rs->parametro->id_parametro);
                }
                elseif ($rs->aplicacion === 'LODO') {
                    $this->agregarEnSubgrupo($grupos['LODO']['Por sector'], $rs->parametro, 'Sector Industrial');
                    $this->quitarDeSugeridos($grupos['LODO'], $rs->parametro->id_parametro);
                }
                elseif ($rs->aplicacion === 'RECEPTOR' && in_array('RECEPTOR', $destinos)) {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Arriba'], $rs->parametro, 'Sector Industrial');
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Abajo'], $rs->parametro, 'Sector Industrial');
                }
            }
        }

        // --- C. REÚSO (Lógica Actualizada: Ordinaria vs Especial) ---
        $aplicaReusoAgua = in_array('REUSO', $destinos);
        $aplicaReusoLodo = in_array('REUSO_LODO', $destinos);

        if (count($tiposReusoSeleccionados) > 0) {
            
            $reglasReuso = \App\Models\CatReglaReuso::join('cat_tipos_reuso', 'cat_reglas_reuso.id_tipo_reuso', '=', 'cat_tipos_reuso.id_tipo_reuso')
                            ->whereIn('cat_reglas_reuso.id_tipo_reuso', $tiposReusoSeleccionados)
                            
                            // *** FILTRO INTELIGENTE: AMBAS O ESPECÍFICAS ***
                            ->where(function($q) use ($tipoPtar) {
                                $q->where('cat_reglas_reuso.aplicacion_ptar', 'AMBAS')
                                  ->orWhere('cat_reglas_reuso.aplicacion_ptar', $tipoPtar);
                            })
                            // ************************************************

                            ->with('parametro.unidad')
                            ->select('cat_reglas_reuso.*', 'cat_tipos_reuso.aplicacion as tipo_matriz')
                            ->get();
            
            foreach($reglasReuso as $rr) {
                if (!$rr->parametro) continue;
                
                $matriz = strtoupper($rr->tipo_matriz);

                if ($matriz === 'LODO') {
                    if ($aplicaReusoLodo) {
                        $this->agregarEnSubgrupo($grupos['LODO']['Biosólidos (Reúso)'], $rr->parametro, 'Normativa Reúso (Lodos)');
                        $this->quitarDeSugeridos($grupos['LODO'], $rr->parametro->id_parametro);
                    }
                } 
                elseif ($matriz === 'AGUA') { 
                    if ($aplicaReusoAgua) {
                        $this->agregarEnSubgrupo($grupos['SALIDA']['Reúso de Agua'], $rr->parametro, 'Normativa Reúso (Agua)');
                        $this->quitarDeSugeridos($grupos['SALIDA'], $rr->parametro->id_parametro);
                    }
                }
            }
        }

        // 4. ORDENAR POR ID PARA PRESENTACIÓN
        foreach ($grupos as &$subgrupos) { 
            foreach ($subgrupos as &$coleccion) {
                $coleccion = $coleccion->sortBy('id_parametro');
            }
        }
        
        return view('admin-dsh.simulador.tabla_resultados', compact('grupos'));
    }


// --- HELPER NUEVO PARA LIMPIEZA ---
// Si un parámetro se vuelve obligatorio por Sector o Reúso, lo sacamos de la lista de "Sugeridos"
// para que no salga duplicado (una vez como obligatorio y otra como sugerido).
private function quitarDeSugeridos(&$grupoPunto, $idParametro) {
    if(isset($grupoPunto['Sugeridos']) && $grupoPunto['Sugeridos']->has($idParametro)) {
        $grupoPunto['Sugeridos']->forget($idParametro);
    }
}
    




    // -- HELPERS --
    private function aplicaATipoPtar($reglaPtar, $ptarSeleccionada) {
        return $reglaPtar === 'AMBAS' || $reglaPtar === $ptarSeleccionada;
    }

    private function agregarEnSubgrupo($coleccion, $parametro, $origen) {
        if (!$coleccion->has($parametro->id_parametro)) {
            $clon = clone $parametro;
            $clon->setAttribute('razones', []); // Inicializar si no existe
            $coleccion->put($parametro->id_parametro, $clon);
        }
        $item = $coleccion->get($parametro->id_parametro);
        $razonesActuales = $item->getAttribute('razones');
        if (!in_array($origen, $razonesActuales)) {
            $razonesActuales[] = $origen;
            $item->setAttribute('razones', $razonesActuales);
        }
    }
}