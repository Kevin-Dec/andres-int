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
        $tipoPtar = $request->tipo_ptar; 
        $sectoresSeleccionados = $request->sectores ?? []; 
        $destinos = $request->destinos ?? []; 
        $tiposReusoSeleccionados = $request->tipos_reuso ?? []; 

        // ========================================================================
        // 🚀 OPTIMIZACIÓN: PRE-CARGAR TODOS LOS LÍMITES EN MEMORIA (1 SOLA CONSULTA)
        // ========================================================================
        $idTipoBusqueda = ($tipoPtar === 'ESPECIAL') ? 2 : 1;
        $sectorPrincipal = (!empty($sectoresSeleccionados)) ? $sectoresSeleccionados[0] : null;

        $limitesPrecargados = \App\Models\CatLimiteNormativo::where(function($q) use ($idTipoBusqueda) {
                $q->where('id_tipo_ptar', $idTipoBusqueda)->orWhereNull('id_tipo_ptar');
            })
            ->when($tipoPtar === 'ESPECIAL' && $sectorPrincipal, function($q) use ($sectorPrincipal) {
                $q->where(function($sub) use ($sectorPrincipal) {
                    $sub->where('id_sector', $sectorPrincipal)->orWhereNull('id_sector');
                });
            })
            // Ordenamos para que los límites con sector específico queden primero
            ->orderByRaw('id_sector IS NULL ASC') 
            ->get();
        // ========================================================================


        // 2. INICIALIZAR ESTRUCTURA
        $grupos = [
            'ENTRADA' => [ 'Obligatorios' => collect(), 'Opcionales' => collect() ],
            'SALIDA' => [ 'Básicos Generales' => collect(), 'Por sector' => collect(), 'Reúso de Agua' => collect(), 'Sugeridos' => collect() ],
            'LODO' => [ 'Físico-Químicos' => collect(), 'Microbiológicos' => collect(), 'Por sector' => collect(), 'Biosólidos (Reúso)' => collect(), 'Sugeridos' => collect() ],
            'RECEPTOR' => [ 'Aguas Arriba' => collect(), 'Aguas Abajo' => collect(), 'Sugeridos' => collect() ],
        ];

        // 3. PROCESAR REGLAS BASE (Configuración Muestreo)
        // Cargamos todo con Eager Loading para evitar consultas extras
        $configuraciones = \App\Models\CatConfiguracionMuestreo::with('parametro.unidad')->get();
        
        foreach($configuraciones as $cfg) {
            if (!$cfg->parametro || !$this->aplicaATipoPtar($cfg->aplicacion_ptar, $tipoPtar)) continue;
            
            // PASAMOS LA COLECCIÓN EN MEMORIA AL HELPER PARA QUE NO CONSULTE LA BD
            $limiteHtml = $this->resolverLimiteVisual($cfg->id_parametro, $cfg->punto_monitoreo, $limitesPrecargados);

            if ($cfg->punto_monitoreo == 'ENTRADA') {
                $subgrupo = $cfg->es_obligatorio ? 'Obligatorios' : 'Opcionales';
                $this->agregarEnSubgrupo($grupos['ENTRADA'][$subgrupo], $cfg->parametro, 'Normativa Base', $limiteHtml);
            }
            elseif ($cfg->punto_monitoreo == 'SALIDA') {
                if ($cfg->es_obligatorio) {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Básicos Generales'], $cfg->parametro, 'Normativa Base', $limiteHtml);
                } else {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)', $limiteHtml);
                }
            }
            elseif ($cfg->punto_monitoreo == 'LODO') {
                if ($cfg->es_obligatorio) {
                    $subgrupoLodo = $cfg->parametro->tipo == 'MICROBIOLOGICO' ? 'Microbiológicos' : 'Físico-Químicos';
                    $this->agregarEnSubgrupo($grupos['LODO'][$subgrupoLodo], $cfg->parametro, 'Normativa Base', $limiteHtml);
                } else {
                    $this->agregarEnSubgrupo($grupos['LODO']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)', $limiteHtml);
                }
            }
            elseif ($cfg->punto_monitoreo == 'RECEPTOR' && in_array('RECEPTOR', $destinos)) {
                if ($cfg->es_obligatorio) {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Arriba'], $cfg->parametro, 'Normativa Base', $limiteHtml);
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Abajo'], $cfg->parametro, 'Normativa Base', $limiteHtml);
                } else {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Sugeridos'], $cfg->parametro, 'Normativa Base (Sugerido)', $limiteHtml);
                }
            }
        }

        // --- B. SECTORES (Solo Especiales) ---
        if ($tipoPtar === 'ESPECIAL' && count($sectoresSeleccionados) > 0) {
            $reglasSector = \App\Models\CatReglaSectorial::whereIn('id_sector', $sectoresSeleccionados)->with('parametro.unidad')->get();
            foreach($reglasSector as $rs) {
                if (!$rs->parametro) continue;

                $limiteHtml = $this->resolverLimiteVisual($rs->id_parametro, $rs->aplicacion == 'AGUA' ? 'SALIDA' : 'LODO', $limitesPrecargados);

                if ($rs->aplicacion === 'AGUA') {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Por sector'], $rs->parametro, 'Sector Industrial', $limiteHtml);
                    $this->quitarDeSugeridos($grupos['SALIDA'], $rs->parametro->id_parametro);
                }
                elseif ($rs->aplicacion === 'LODO') {
                    $this->agregarEnSubgrupo($grupos['LODO']['Por sector'], $rs->parametro, 'Sector Industrial', $limiteHtml);
                    $this->quitarDeSugeridos($grupos['LODO'], $rs->parametro->id_parametro);
                }
            }
        }

        // --- C. REÚSO ---
        $aplicaReusoAgua = in_array('REUSO', $destinos);
        $aplicaReusoLodo = in_array('REUSO_LODO', $destinos);

        if (count($tiposReusoSeleccionados) > 0) {
            $reglasReuso = \App\Models\CatReglaReuso::join('cat_tipos_reuso', 'cat_reglas_reuso.id_tipo_reuso', '=', 'cat_tipos_reuso.id_tipo_reuso')
                            ->whereIn('cat_reglas_reuso.id_tipo_reuso', $tiposReusoSeleccionados)
                            ->where(function($q) use ($tipoPtar) {
                                $q->where('cat_reglas_reuso.aplicacion_ptar', 'AMBAS')
                                  ->orWhere('cat_reglas_reuso.aplicacion_ptar', $tipoPtar);
                            })
                            ->with('parametro.unidad')
                            ->select('cat_reglas_reuso.*', 'cat_tipos_reuso.aplicacion as tipo_matriz')
                            ->get();
            
            foreach($reglasReuso as $rr) {
                if (!$rr->parametro) continue;
                $matriz = strtoupper($rr->tipo_matriz);
                
                $limiteHtml = '<span class="badge bg-cyan-lt">Según Lineamiento Reúso</span>';

                if ($matriz === 'LODO' && $aplicaReusoLodo) {
                    $this->agregarEnSubgrupo($grupos['LODO']['Biosólidos (Reúso)'], $rr->parametro, 'Normativa Reúso (Lodos)', $limiteHtml);
                    $this->quitarDeSugeridos($grupos['LODO'], $rr->parametro->id_parametro);
                } 
                elseif ($matriz === 'AGUA' && $aplicaReusoAgua) { 
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Reúso de Agua'], $rr->parametro, 'Normativa Reúso (Agua)', $limiteHtml);
                    $this->quitarDeSugeridos($grupos['SALIDA'], $rr->parametro->id_parametro);
                }
            }
        }

        foreach ($grupos as &$subgrupos) { 
            foreach ($subgrupos as &$coleccion) {
                $coleccion = $coleccion->sortBy('id_parametro');
            }
        }
        
        return view('admin-dsh.simulador.tabla_resultados', compact('grupos'));
    }



    // =========================================================================================
    // HELPER OPTIMIZADO: BUSCA EN LA COLECCIÓN DE MEMORIA (0 CONSULTAS A BD)
    // =========================================================================================
    private function resolverLimiteVisual($idParametro, $puntoMonitoreo, $limitesPrecargados) 
    {
         // La Entrada y el Medio Receptor son puntos de monitoreo para eficiencia e impacto, no de cumplimiento normativo de vertido (Tabla 2 y 3).
        if (in_array($puntoMonitoreo, ['ENTRADA', 'RECEPTOR'])) {
            return '<span class="text-muted fst-italic">Solo Reportar</span>';
        }
        
        $idMatriz = ($puntoMonitoreo === 'LODO') ? 2 : 1;
        
        // Filtramos la colección en memoria RAM (Súper rápido)
        $limite = $limitesPrecargados->first(function($item) use ($idParametro, $idMatriz) {
            return $item->id_parametro == $idParametro && $item->id_matriz == $idMatriz;
        });

        if (!$limite) return '<span class="badge bg-light text-muted" title="No hay un límite legal aplicable para este tipo de planta">N/A</span>';
        
        if ($limite->criterio === 'REPORTAR') {
            return '<span class="badge bg-secondary-lt">Solo Reportar</span>';
        }

        if ($limite->limite_min > 0) {
            return '<span class="fw-bold text-danger">' . $limite->limite_min . ' a ' . $limite->limite_max . '</span>';
        }
        
        return '<span class="fw-bold text-danger">Máx. ' . $limite->limite_max . '</span>';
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

   
// --- HELPER ACTUALIZADO ---
    private function agregarEnSubgrupo($coleccion, $parametro, $origen, $limiteHtml = 'N/D') {
        if (!$coleccion->has($parametro->id_parametro)) {
            $clon = clone $parametro;
            $clon->setAttribute('razones', []); 
            $clon->setAttribute('limite_html', $limiteHtml); // <--- GUARDAMOS EL LÍMITE AQUÍ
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