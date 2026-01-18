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
        // 1. OBTENER INPUTS DEL FORMULARIO
        $tipoPtar = $request->tipo_ptar; 
        $sectoresSeleccionados = $request->sectores ?? []; 
        $destinos = $request->destinos ?? []; 
        $tiposReusoSeleccionados = $request->tipos_reuso ?? []; 

        // 2. INICIALIZAR LA ESTRUCTURA DE AGRUPACIÓN
        // Cada punto de monitoreo tendrá sus propias sub-categorías.
        $grupos = [
            'ENTRADA' => ['Obligatorios' => collect(), 'Opcionales' => collect()],
            'SALIDA' => ['Básicos Generales' => collect(), 'Por sector' => collect(), 'Reúso de Agua' => collect()],
            'RECEPTOR' => ['Aguas Arriba' => collect(), 'Aguas Abajo' => collect()],
            'LODO' => ['Físico-Químicos' => collect(), 'Microbiológicos' => collect()],
        ];

        // 3. PROCESAR TODAS LAS REGLAS DE LA BASE DE DATOS
        
        // --- A. REGLAS BASE (Configuración de Muestreo) ---
        $configuraciones = \App\Models\CatConfiguracionMuestreo::with('parametro.unidad')->get();
        foreach($configuraciones as $cfg) {
            // Si el parámetro no existe o no aplica al tipo de PTAR, lo ignoramos.
            if (!$cfg->parametro || !$this->aplicaATipoPtar($cfg->aplicacion_ptar, $tipoPtar)) continue;
            
            // Lógica para ENTRADA
            if ($cfg->punto_monitoreo == 'ENTRADA') {
                $subgrupo = $cfg->es_obligatorio ? 'Obligatorios' : 'Opcionales';
                $this->agregarEnSubgrupo($grupos['ENTRADA'][$subgrupo], $cfg->parametro, 'Normativa Base');
            }
            // Lógica para SALIDA (solo obligatorios de la base)
            elseif ($cfg->punto_monitoreo == 'SALIDA' && $cfg->es_obligatorio) {
                $this->agregarEnSubgrupo($grupos['SALIDA']['Básicos Generales'], $cfg->parametro, 'Normativa Base');
            }
            // Lógica para MEDIO RECEPTOR (CONDICIONAL)
            // Solo se ejecuta si el usuario marcó la casilla "Medio Receptor"
            elseif ($cfg->punto_monitoreo == 'RECEPTOR' && $cfg->es_obligatorio && in_array('RECEPTOR', $destinos)) {
                $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Arriba'], $cfg->parametro, 'Normativa Base');
                $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Abajo'], $cfg->parametro, 'Normativa Base');
            }
            // Lógica para LODOS
             elseif ($cfg->punto_monitoreo == 'LODO' && $cfg->es_obligatorio) {
                $subgrupoLodo = $cfg->parametro->tipo == 'MICROBIOLOGICO' ? 'Microbiológicos' : 'Físico-Químicos';
                $this->agregarEnSubgrupo($grupos['LODO'][$subgrupoLodo], $cfg->parametro, 'Normativa Base');
            }
        }

        // --- B. REGLAS SECTORIALES (Solo para PTAR Especial) ---
        if ($tipoPtar === 'ESPECIAL' && count($sectoresSeleccionados) > 0) {
            $reglasSector = \App\Models\CatReglaSectorial::whereIn('id_sector', $sectoresSeleccionados)->with('parametro.unidad')->get();
            foreach($reglasSector as $rs) {
                if (!$rs->parametro) continue;

                // Parámetros de sector para efluente
                if ($rs->aplicacion === 'AGUA') {
                    $this->agregarEnSubgrupo($grupos['SALIDA']['Por sector'], $rs->parametro, 'Sector Industrial');
                }
                // Parámetros de sector para río (CONDICIONAL)
                elseif ($rs->aplicacion === 'RECEPTOR' && in_array('RECEPTOR', $destinos)) {
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Arriba'], $rs->parametro, 'Sector Industrial');
                    $this->agregarEnSubgrupo($grupos['RECEPTOR']['Aguas Abajo'], $rs->parametro, 'Sector Industrial');
                }
            }
        }

        // --- C. REGLAS DE REÚSO (Solo si se seleccionó) ---
        if (in_array('REUSO', $destinos) && count($tiposReusoSeleccionados) > 0) {
            $reglasReuso = \App\Models\CatReglaReuso::whereIn('id_tipo_reuso', $tiposReusoSeleccionados)->with('parametro.unidad')->get();
            foreach($reglasReuso as $rr) {
                if (!$rr->parametro) continue;
                $this->agregarEnSubgrupo($grupos['SALIDA']['Reúso de Agua'], $rr->parametro, 'Normativa Reúso');
            }
        }

        // 4. ORDENAR CADA SUB-COLECCIÓN ALFABÉTICAMENTE
        foreach ($grupos as &$subgrupos) { 
            foreach ($subgrupos as &$coleccion) {
                $coleccion = $coleccion->sortBy('nombre');
            }
        }
        
        // 5. DEVOLVER LA VISTA CON LOS DATOS AGRUPADOS
        return view('admin-dsh.simulador.tabla_resultados', compact('grupos'));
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