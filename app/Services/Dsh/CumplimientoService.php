<?php

namespace App\Services\Dsh;

use App\Models\DshProgramacionAnual;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CumplimientoService
{
    /**
     * Analiza el cumplimiento normativo basado estrictamente en el RTS 13.05.01:18.
     * Detecta inconsistencias de frecuencia, parámetros, simultaneidad y tipos de muestra.
     *
     * @param DshProgramacionAnual $prog
     * @return array
     */
    public function analizarCumplimiento(DshProgramacionAnual $prog)
    {
        $alertas = [];
        $cumplimientoGeneral = true;

        // DATOS DE CONTEXTO
        $tipoPtarId = $prog->ptar->id_tipo_ptar; // 1: Ordinaria, 2: Especial
        $tipoPtarLabel = ($tipoPtarId == 1) ? 'ORDINARIA' : 'ESPECIAL';
        $caudal = $prog->caudal_operativo;

        // =========================================================================
        // 1. VERIFICACIÓN DE FRECUENCIA DE AGUA (Tablas 9, 10 y 11 del RTS)
        // =========================================================================
        
        $reglaFreqAgua = DB::table('cat_reglas_frecuencia_global')
            ->where('id_matriz', 1) // AGUA
            ->where(function($q) use ($tipoPtarId) {
                $q->where('id_tipo_ptar', $tipoPtarId)
                  ->orWhereNull('id_tipo_ptar');
            })
            ->where('rango_min', '<=', $caudal)
            ->where('rango_max', '>=', $caudal)
            ->first();

        if ($reglaFreqAgua) {
            // Contamos eventos de SALIDA (Efluente)
            $eventosSalida = $prog->eventos->filter(function($e) {
                return $e->punto && $e->punto->codigo === 'PTAR_SAL';
            })->count();

            if ($eventosSalida < $reglaFreqAgua->cantidad_muestreos) {
                $alertas[] = [
                    'tipo' => 'danger',
                    'titulo' => 'Frecuencia de Muestreo Insuficiente',
                    'mensaje' => "Para una PTAR {$tipoPtarLabel} con caudal de {$caudal} m³/d, el RTS exige al menos {$reglaFreqAgua->cantidad_muestreos} monitoreos de Efluente al año. Se programaron {$eventosSalida}."
                ];
                $cumplimientoGeneral = false;
            }
        }

        // =========================================================================
        // 2. VALIDACIÓN DE SIMULTANEIDAD (EFICIENCIA DE REMOCIÓN)
        // =========================================================================
        
        $fechasEntrada = $prog->eventos->filter(fn($e) => $e->punto && $e->punto->codigo === 'PTAR_ENT')
            ->map(fn($e) => $e->fecha_hora_programada->format('Y-m-d'))
            ->unique();

        $fechasSalida = $prog->eventos->filter(fn($e) => $e->punto && $e->punto->codigo === 'PTAR_SAL')
            ->map(fn($e) => $e->fecha_hora_programada->format('Y-m-d'))
            ->unique();

        // Buscamos fechas que estén en Salida pero NO en Entrada
        $fechasSinPar = $fechasSalida->diff($fechasEntrada);

        if ($fechasSinPar->count() > 0) {
            $listaFechas = $fechasSinPar->map(fn($f) => Carbon::parse($f)->format('d/m/Y'))->implode(', ');
            
            $alertas[] = [
                'tipo' => 'danger',
                'titulo' => 'Error de Simultaneidad (Eficiencia)',
                'mensaje' => "Para calcular la eficiencia de remoción, el muestreo de Entrada y Salida debe ser simultáneo. En las siguientes fechas programó Salida sin su contraparte de Entrada: {$listaFechas}."
            ];
            $cumplimientoGeneral = false;
        }

        // =========================================================================
        // 3. VERIFICACIÓN DE PARÁMETROS OBLIGATORIOS (ENTRADA Y SALIDA)
        // =========================================================================
        
        $puntosAnalisis = ['ENTRADA', 'SALIDA'];

        foreach ($puntosAnalisis as $puntoRef) {
            // 3.1 Obtener qué exige el catálogo
            $paramsObligatorios = DB::table('cat_configuracion_muestreo')
                ->join('cat_parametros', 'cat_configuracion_muestreo.id_parametro', '=', 'cat_parametros.id_parametro')
                ->where('punto_monitoreo', $puntoRef)
                ->whereIn('aplicacion_ptar', ['AMBAS', $tipoPtarLabel])
                ->where('es_obligatorio', 1)
                ->select('cat_parametros.id_parametro', 'cat_parametros.nombre')
                ->get();

            if ($paramsObligatorios->isEmpty()) continue;

            // 3.2 Buscar eventos
            $codigoPunto = ($puntoRef == 'ENTRADA') ? 'PTAR_ENT' : 'PTAR_SAL';
            
            $eventosDelPunto = $prog->eventos->filter(function($e) use ($codigoPunto) {
                return $e->punto && $e->punto->codigo === $codigoPunto;
            });

            if ($eventosDelPunto->count() == 0 && $paramsObligatorios->count() > 0) {
                if ($puntoRef == 'ENTRADA') {
                    $alertas[] = [
                        'tipo' => 'danger',
                        'titulo' => "Falta Monitoreo de {$puntoRef}",
                        'mensaje' => "El RTS exige realizar análisis en la {$puntoRef} (Afluente) para determinar la eficiencia (DQO/DBO/SST), pero no ha programado ningún evento."
                    ];
                    $cumplimientoGeneral = false;
                }
                continue; 
            }

            // 3.3 Verificar evento por evento
            foreach ($eventosDelPunto as $evento) {
                // CORRECCIÓN: Definimos la fecha AQUÍ para que sirva en todo el bucle
                $fecha = $evento->fecha_hora_programada ? $evento->fecha_hora_programada->format('d/m/Y') : 'S/F';

                $idsProgramados = $evento->detalles->pluck('id_parametro')->toArray();
                $idsObligatorios = $paramsObligatorios->pluck('id_parametro')->toArray();
                
                $faltantes = array_diff($idsObligatorios, $idsProgramados);

                if (!empty($faltantes)) {
                    $nombresFaltantes = $paramsObligatorios->whereIn('id_parametro', $faltantes)->pluck('nombre')->implode(', ');
                    
                    $alertas[] = [
                        'tipo' => 'warning',
                        'titulo' => "Parámetros Incompletos en {$puntoRef}",
                        'mensaje' => "Evento {$fecha} ({$puntoRef}): Faltan parámetros normativos: {$nombresFaltantes}."
                    ];
                }

                // 3.4 Validación de Tipo de Muestra
                if ($evento->tipo_muestra === 'SIMPLE' && $puntoRef === 'SALIDA') {
                    // Ver si están midiendo DBO5 (id 2) o DQO (id 1)
                    $mideCargaOrganica = in_array(1, $idsProgramados) || in_array(2, $idsProgramados);
                    if ($mideCargaOrganica) {
                        $alertas[] = [
                            'tipo' => 'info',
                            'titulo' => 'Tipo de Muestra (Sugerencia)',
                            'mensaje' => "Evento {$fecha}: Ha seleccionado muestra SIMPLE para DQO/DBO. El RTS recomienda muestra COMPUESTA para caracterizar la descarga."
                        ];
                    }
                }
            }
        }

        // =========================================================================
        // 4. LODOS RESIDUALES (Tabla 12 RTS)
        // =========================================================================
        
        if ($prog->produccion_lodos > 0) {
            $reglaLodos = DB::table('cat_reglas_frecuencia_global')
                ->where('id_matriz', 2) // LODO
                ->where(function($q) use ($tipoPtarId) {
                    $q->where('id_tipo_ptar', $tipoPtarId)->orWhereNull('id_tipo_ptar');
                })
                ->where('rango_min', '<=', $prog->produccion_lodos)
                ->where('rango_max', '>=', $prog->produccion_lodos)
                ->first();

            $eventosLodo = $prog->eventos->filter(function($e) {
                return $e->punto && $e->punto->matriz && $e->punto->matriz->codigo === 'LODO';
            })->count();

            if ($reglaLodos && $eventosLodo < $reglaLodos->cantidad_muestreos) {
                $alertas[] = [
                    'tipo' => 'warning',
                    'titulo' => 'Frecuencia Lodos Insuficiente',
                    'mensaje' => "Para una producción de {$prog->produccion_lodos} Ton/año, se requieren {$reglaLodos->cantidad_muestreos} análisis de lodos (Tabla 12 RTS). Programados: {$eventosLodo}."
                ];
            }

            // Validación de Reúso de Lodos
            if ($prog->realiza_reuso_lodos) {
                $paramsReusoIds = [11, 12, 14]; 
                $cumpleReuso = false;

                foreach ($prog->eventos as $ev) {
                    if ($ev->punto && $ev->punto->matriz && $ev->punto->matriz->codigo === 'LODO') {
                        $prms = $ev->detalles->pluck('id_parametro')->toArray();
                        if (count(array_intersect($paramsReusoIds, $prms)) === count($paramsReusoIds)) {
                            $cumpleReuso = true; 
                            break;
                        }
                    }
                }

                if (!$cumpleReuso) {
                    $alertas[] = [
                        'tipo' => 'danger',
                        'titulo' => 'Requisitos de Reúso de Lodos',
                        'mensaje' => "Indicó que realiza reúso/disposición de lodos, pero no se encontraron los análisis microbiológicos obligatorios (Coliformes, Salmonella, Helmintos)."
                    ];
                }
            }
        }

        // =========================================================================
        // 5. PARÁMETROS SECTORIALES (Solo Especiales)
        // =========================================================================
        
        if ($tipoPtarId == 2) { 
            $sectoresIds = DB::table('dsh_ptars_sectores')->where('id_ptar', $prog->id_ptar)->pluck('id_sector');
            
            if ($sectoresIds->count() > 0) {
                $paramsSectoriales = DB::table('cat_reglas_sectoriales')
                    ->join('cat_parametros', 'cat_reglas_sectoriales.id_parametro', '=', 'cat_parametros.id_parametro')
                    ->whereIn('id_sector', $sectoresIds)
                    ->where('aplicacion', 'AGUA')
                    ->pluck('cat_parametros.nombre', 'cat_parametros.id_parametro')
                    ->toArray();

                $idsSectoriales = array_keys($paramsSectoriales);

                foreach($prog->eventos as $evento) {
                    if (!$evento->punto || $evento->punto->codigo !== 'PTAR_SAL') continue;

                    $programados = $evento->detalles->pluck('id_parametro')->toArray();
                    $faltanSec = array_diff($idsSectoriales, $programados);

                    if (!empty($faltanSec)) {
                        $nombres = array_slice(array_intersect_key($paramsSectoriales, array_flip($faltanSec)), 0, 3);
                        $textoFalta = implode(', ', $nombres) . (count($faltanSec)>3 ? '...' : '');
                        
                        // Aquí la fecha ya se define por separado
                        $fecha = $evento->fecha_hora_programada ? $evento->fecha_hora_programada->format('d/m/Y') : 'S/F';

                        $alertas[] = [
                            'tipo' => 'info',
                            'titulo' => 'Verificar Parámetros Sectoriales',
                            'mensaje' => "El evento del {$fecha} no incluye: {$textoFalta}. Verifique si aplica según su etapa productiva."
                        ];
                    }
                }
            }
        }

        return [
            'es_valido' => $cumplimientoGeneral,
            'alertas' => $alertas
        ];
    }
}