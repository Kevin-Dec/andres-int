<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ptar;
use Carbon\Carbon;

class ApiMapasController extends Controller
{
    public function getPtarsGeoJson()
    {
        // 1. Obtener PTARs que tengan coordenadas válidas
        // Usamos 'with' para traer las programaciones en una sola consulta (Eager Loading)
        $ptars = Ptar::with(['programaciones' => function($q) {
                        // Ordenamos las programaciones por año descendente (la más reciente primero)
                        $q->orderBy('anio', 'desc');
                    }])
                    ->whereNotNull('latitud')
                    ->whereNotNull('longitud')
                    // Opcional: Si solo quieres las activas
                    // ->where('estado', 'ACTIVA') 
                    ->get();

        // 2. Transformar cada PTAR en un "Feature" de GeoJSON
        $features = $ptars->map(function($ptar) {
            
            // Lógica para obtener el estado de la programación más reciente (para semaforización en el mapa)
            $ultimaProg = $ptar->programaciones->first();
            
            $estadoUltimo = $ultimaProg ? $ultimaProg->estado : 'SIN_PROGRAMACION';
            $anioUltimo   = $ultimaProg ? $ultimaProg->anio : null;

            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    // Importante: GeoJSON usa el orden [Longitud, Latitud] (X, Y)
                    'coordinates' => [
                        (float) $ptar->longitud, 
                        (float) $ptar->latitud
                    ]
                ],
                'properties' => [
                    // --- DATOS GENERALES DE LA PLANTA ---
                    'id'           => $ptar->id_ptar,
                    'codigo'       => $ptar->codigo_dsh,
                    'nombre'       => $ptar->nombre_ptar,
                    'ubicacion'    => $ptar->direccion_fisica ?? 'No registrada',
                    'estado_ptar'  => $ptar->estado, // ACTIVA, INACTIVA, ETC.
                    'tipo_planta'  => ($ptar->id_tipo_ptar == 1) ? 'ORDINARIA' : 'ESPECIAL',

                    // --- DATOS RESUMIDOS (Para pintar iconos rápido) ---
                    'ultimo_anio_presentado' => $anioUltimo,
                    'estado_actual_prog'     => $estadoUltimo, // BORRADOR, ENVIADO, APROBADO

                    // --- DETALLE DE PROGRAMACIONES (Array completo) ---
                    // Esto servirá para mostrar una tabla dentro del popup del mapa
                    'historial_programacion' => $ptar->programaciones->map(function($prog) {
                        return [
                            'id_prog' => $prog->id_programacion,
                            'anio'    => $prog->anio,
                            'estado'  => $prog->estado,
                            'caudal'  => $prog->caudal_operativo . ' m3/día',
                            'lodos'   => $prog->produccion_lodos . ' Ton/año',
                            'reuso'   => $prog->realiza_reuso_lodos ? 'SÍ' : 'NO',
                            'fecha'   => $prog->fecha_presentacion ? Carbon::parse($prog->fecha_presentacion)->format('d/m/Y') : 'Pendiente'
                        ];
                    })
                ]
            ];
        });

        // 3. Devolver la respuesta en formato GeoJSON estándar
        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features
        ]);
    }
}