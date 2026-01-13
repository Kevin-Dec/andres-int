@extends('layouts.template')
@section('pretittle')
<div class="col-sm-12 col-md-2">
    <a href="{{route('proyectos.detalle', [$Proyecto->PROY_ID])}}" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
</div>
@endsection
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<script>
    function abrirVisorSimacc() {
        // 1. Obtener coordenadas crudas desde el objeto Blade $Proyecto
        const rawCoords = "{{ $Proyecto->PROY_UBICACION ?? '' }}";

        // 2. Validaciones básicas
        if (!rawCoords || rawCoords.trim() === '') {
            alert('No hay coordenadas disponibles en este proyecto para visualizar en el mapa.');
            return;
        }

        try {
            // 3. Limpieza: Quitar paréntesis y separar por comas
            // Formato esperado BD: (Lat, Lon),(Lat, Lon)...
            const cleanCoords = rawCoords.replaceAll('(', '').replaceAll(')', '').split(',');

            // 4. Inversión de Coordenadas
            // La BD tiene Latitud,Longitud. SIMACC necesita Longitud,Latitud.
            let paresInvertidos = [];
            for (let i = 0; i < cleanCoords.length; i += 2) {
                let lat = cleanCoords[i].trim();
                let lon = cleanCoords[i + 1].trim();
                // Guardamos como "Lon,Lat"
                paresInvertidos.push(`${lon},${lat}`);
            }

            // 5. Unir para la URL
            const wherestr = paresInvertidos.join(',');

            // 6. Construir URL y abrir
            const url = `https://simacc.ambiente.gob.sv/map?wherestr=${wherestr}&gtype=polygon`;
            window.open(url, '_blank');

        } catch (e) {
            console.error(e);
            alert('Error al procesar el formato de las coordenadas.');
        }
    }
</script>


@endsection
@section('content')



<div class="card shadow" style="min-height: 150px;">
    <div class="col-12 row p-3">
        <h2><b>Descripción del proyecto</b></h2>
    </div>
    <div class="row m-3 mt-0 mb-2">
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Nombre proyecto</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Sector</b></div>
            <div class="col-12 small">{{$Proyecto->SECT_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Monto</b></div>
            <div class="col-12 small">$ {{$Proyecto->PROY_MONTO}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Departamento</b></div>
            <div class="col-12 small">{{$Proyecto->DEPA_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Municipio</b></div>
            <div class="col-12 small">{{$Proyecto->MUNI_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Dirección</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_DIRECCION}}</div>
        </div>
        
        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Descripción</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_DESCRIPCION}}</div>
        </div>

        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
    <div class="col-12 small"><b>Ubicación Geoespacial (Vértices)</b></div>
    <div class="col-12 small">
        @php
            // 1. Limpieza y preparación de datos
            $cadenaLimpia = str_replace(['(', ')', ' '], '', $Proyecto->PROY_UBICACION);
            $arrayDatos = explode(',', $cadenaLimpia);
            
            // Calcular cuántos pares de coordenadas existen
            $totalComponentes = count($arrayDatos);
            $totalVertices = floor($totalComponentes / 2); 
            
            // Límite para mostrar lista completa (Ej: 10 para vista web para no ocupar mucho espacio)
            $limiteVisualizacion = 10; 
            $esListaCompleta = ($totalVertices <= $limiteVisualizacion);
        @endphp

        {{-- Tabla con scroll vertical para que no ocupe mucho espacio --}}
        <div class="table-responsive border rounded" style="max-height: 200px; overflow-y: auto;">
            <table class="table table-sm table-striped mb-0" style="font-size: 0.8rem;">
                <thead class="bg-light" style="position: sticky; top: 0;">
                    <tr>
                        <th>Punto</th>
                        <th>Latitud</th>
                        <th>Longitud</th>
                    </tr>
                </thead>
                <tbody>
                    @if($esListaCompleta)
                        {{-- CASO 1: Pocos vértices (Casa/Terreno) --}}
                        @for ($i = 0; $i < $totalVertices; $i++)
                            @php
                                $lat = $arrayDatos[$i * 2] ?? '-';
                                $lon = $arrayDatos[($i * 2) + 1] ?? '-';
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ trim($lat) }}</td>
                                <td>{{ trim($lon) }}</td>
                            </tr>
                        @endfor
                    @else
                        {{-- CASO 2: Muchos vértices (Carretera) - Muestreo --}}
                        @php
                            $indices = [
                                0 => "Inicio",
                                floor($totalVertices * 0.25) => "25%",
                                floor($totalVertices * 0.50) => "Centro",
                                floor($totalVertices * 0.75) => "75%",
                                $totalVertices - 1 => "Fin"
                            ];
                        @endphp

                        @foreach($indices as $indice => $label)
                            @php
                                $lat = $arrayDatos[$indice * 2] ?? '-';
                                $lon = $arrayDatos[($indice * 2) + 1] ?? '-';
                            @endphp
                            <tr>
                                <td><strong>{{ $label }}</strong></td>
                                <td>{{ trim($lat) }}</td>
                                <td>{{ trim($lon) }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        
        {{-- Nota informativa --}}
        <div class="mt-1 text-muted" style="font-size: 0.75rem;">
            <em>Total vértices: {{ number_format($totalVertices) }}. 
            @if(!$esListaCompleta) Se muestra resumen equidistante. @endif
            </em>
        </div>
    </div>
</div>

    </div>
</div>

<div class="card shadow mt-3">
    <iframe src="https://proximity.ambiente.gob.sv/html/mapproximity.php?id={{$Proyecto->PROY_ID}}"  marginwidth="0" frameborder="0" scrolling="auto" marginheight="0" style="width: 100%; height: 700px" name="I1" vspace="0" hspace="0"></iframe>
</div>

<div class="card shadow mt-3">
    <!-- CORRECCIÓN: Usar card-body y quitar el 'm-3' del row para evitar desbordamiento -->
    <div class="card-body row p-3">
        
        <!-- 1. Botón Ver Respuesta -->
        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
            <div class="small mb-1"><b>Respuesta obtenida</b></div>
            <form action="{{route('ver-datos-pdf')}}" method="POST" class="d-flex" style="width: 100%;">
                @csrf
                <input type="hidden" name="IdProyecto" value="{{$Proyecto->PROY_ID}}">
                <button class="btn colorSea text-white w-100" formtarget="_blank">
                    Ver respuesta
                </button>
            </form>
        </div>

        <!-- 2. Botón Bajar KML -->
        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
            <div class="small mb-1"><b>Archivo kml</b></div>
            <a class="btn colorSea text-white w-100" target="_blank" href="{{route('generar-kml')}}">
                Bajar kml
            </a>
        </div>

        <!-- 3. Botón de Acción (Solo Admin) -->
        @if(in_array(10, Session::get('privilegios')))
            <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                <div class="small mb-1"><b>Botón de acción</b></div>
                <button class="btn colorSea text-white w-100"
                onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$Proyecto->PROY_ID, 1])}}', '#modal-content', true, '#modal-used')">
                Aceptar o anular
                </button>
            </div>
        @else
            <!-- Espacio vacío si no es admin para mantener alineación -->
            <div class="col-xl-3 col-md-6 col-sm-12 mb-2 d-none d-xl-block"></div>
        @endif

        <!-- 4. Botón SIMACC (Corregido) -->
        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
            <div class="small mb-1"><b>Ubicación Geoespacial</b></div>
            {{-- Se agrega w-100 para ancho total y d-flex para centrar icono y texto --}}
            <button class="btn btn-info text-white w-100 d-flex justify-content-center align-items-center" onclick="abrirVisorSimacc()">
                <i class="fas fa-map-marked-alt" style="margin-right: 8px;"></i> SIMACC
            </button>
        </div>

    </div>
</div>

<div class="card shadow mt-3 p-3" style="min-height: 150px;">


    @php
        $FormActual = $N3 = $N2 = $NV = 0
    @endphp

    @foreach($Preguntas as $Pregunta)

        @if($FormActual != $Pregunta->SECF_ID)

            @if($FormActual > 0)

                    </tbody>
                </table>
            </div>
            @endif

            <div class="col-12 m-0 p-0 row mt-3 mb-3">
                <h2 class="font-weight-bold">{{$Pregunta->SECF_NOMBRE}}</h2>
                <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
            </div>

            <div class="table-responsive col-12 m-0 p-0 mb-4">
                <table class="table table-bordered col-11" id="dataTable" cellspacing="0">
                    <thead class=" whiteSmoke">
                        <tr>
                            <td class="col-6">Pregunta</td>
                            <td class="col-3">Valor</td>
                            <td class="col-1">N2</td>
                            <td class="col-1">N3</td>
                            <td class="col-1">NV</td>
                        </tr>
                    </thead>
                    <tbody>
        @endif
        <tr>
            @php
                $N2 += $Pregunta->N2;
                $N3 += $Pregunta->N3;
                $NV += $Pregunta->NV;
            @endphp
            <td>{{$Pregunta->PREG_NOMBRE}}</td>
            <td>
                @if ($Pregunta->TIPE_ID == 9)
                    @php
                        $urlDocumento = '#'; // Valor por defecto si falla
                        try {
                            // Intentamos generar la URL firmada
                            $urlDocumento = DocMigrado("/$Proyecto->PROY_ID/CATEGORIZACION/$Pregunta->Valor", $Proyecto->PROY_MIGRADO);
                        } catch (\Throwable $e) {
                            // Si falla (ej. no existe el keyfile), capturamos el error silenciosamente
                            // Puedes descomentar la siguiente linea si quieres ver el error en el log de laravel
                            // \Log::error("Error generando link DocMigrado: " . $e->getMessage());
                            $urlDocumento = 'javascript:alert("Error: No se pudo conectar con Google Cloud Storage (Falta KeyFile).");';
                        }
                    @endphp

                    <a href="{{ $urlDocumento }}" class="" target="_blank">
                        {{$Pregunta->Valor}}
                    </a>
                @else
                    {{$Pregunta->Valor}}
                @endif
            </td>
            <td>{{$Pregunta->N2}}</td>
            <td>{{$Pregunta->N3}}</td>
            <td>{{$Pregunta->NV}}</td>
        </tr>


        @php
            $FormActual = $Pregunta->SECF_ID;
        @endphp
    @endforeach
            <tr>
                <td colspan="2" class="text-center"><h2><b>TOTAL</b></h2></td>
                <td><h2>{{$N2}}</h2></td>
                <td><h2>{{$N3}}</h2></td>
                <td><h2>{{$NV}}</h2></td>
            </tr>

            </tbody>
        </table>
    </div>
</div>


@endsection
