@extends('layouts.template')
@section('pretittle')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('pretittle', 'Vista general')
@section('tittle', 'DETALLE DE TRAMITES MATERIALES PELIGROSOS')

@section("scripts")
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD9CTMk051T01OPEiJu433_FD6O7-kdGHo&signed_in=true&libraries=drawing&callback=initMap">
    </script>

    <script>
            var map;
            var shapes = [];
            var zoomUser = 0;
            var latUser = "";
            var LngUser = "";
            var myPolygon = "";

            function initMap() {

                var Polygon = $('#CoorProyecto').text();

                if (latUser == "") {

                    var arr = [];
                    var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
                    sets[0] = sets[0].replace('(', '');
                    var latlong = sets[0].split(",");

                    latUser = parseFloat(latlong[0]);
                    LngUser = parseFloat(latlong[1]);
                }

                var latlng = new google.maps.LatLng(latUser, LngUser);

                map = new google.maps.Map(document.getElementById('map'), {
                    center: latlng,
                    zoom: 19,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                });

                geocoder = new google.maps.Geocoder();
                drawingManager = new google.maps.drawing.DrawingManager({
                    drawingMode: google.maps.drawing.OverlayType.MARKER,
                    drawingControl: false,
                    drawingControlOptions: {
                        position: google.maps.ControlPosition.TOP_CENTER,
                        drawingModes: [
                            google.maps.drawing.OverlayType.POLYGON
                        ]
                    },
                    markerOptions: {
                        icon: '../Images/marcadoro.png'
                    },
                    circleOptions: {
                        fillColor: '#ffff00',
                        fillOpacity: 1,
                        strokeWeight: 5,
                        clickable: false,
                        editable: true,
                        zIndex: 1
                    }
                });

                drawingManager.setMap(map);

                if (Polygon.length > 0) {
                    var arr = [];
                    var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
                    for (i = 0; i < sets.length; ++i) {
                        var latlong = sets[i].replace('(', '').split(",");
                        arr.push(new google.maps.LatLng(parseFloat(latlong[0]), parseFloat(latlong[1])))
                    }

                    myPolygon = new google.maps.Polygon({
                        paths: arr,
                        draggable: false,
                        editable: false
                    });

                    myPolygon.setMap(map);
                }
            }

    </script>  

    <script>
            function redirigirMapa() {
                const coorTexto = document.getElementById('CoorProyecto').innerText.trim();

                if (!coorTexto) {
                    alert('No hay coordenadas disponibles.');
                    return;
                }

                const coordenadas = coorTexto
                    .replaceAll('(', '')
                    .replaceAll(')', '')
                    .split(',')
                    .map(coord => coord.trim());

                if (coordenadas.length % 2 !== 0) {
                    alert('Formato de coordenadas inválido.');
                    return;
                }

                const pares = [];
                for (let i = 0; i < coordenadas.length; i += 2) {
                    const lat = coordenadas[i];
                    const lng = coordenadas[i + 1];
                    pares.push(`${lng},${lat}`);
                }

                const wherestr = pares.join(',');
                const url = `https://visorsima.ambiente.gob.sv/map?wherestr=${wherestr}&gtype=polygon`;

                window.open(url, '_blank');
            }
    </script>   

    <script>
        function verPdf(id) {
            const url = `{{ url('administrar/proyecto/matpel/factura/pdf') }}/${id}`;
            document.getElementById('pdfViewer').src = url;

            const modal = new bootstrap.Modal(
                document.getElementById('pdfModal')
            );
            modal.show();
        }
    </script>

    <script>
        function verPdfMsds(id) {
            const url = `{{ url('administrar/proyecto/matpel/material/pdf') }}/${id}`;
            document.getElementById('pdfViewer').src = url;

            const modal = new bootstrap.Modal(
                document.getElementById('pdfModal')
            );
            modal.show();
        }
    </script>

    <script>
        let accionPendiente = '';
        const modalObs = new bootstrap.Modal(document.getElementById('modalObservacion'));

        function accionTramite(accion) {
            accionPendiente = accion;
            
            if (accion === 'observado') {
                // En tu caso 'rechazar' equivale a 'observar' para el API
                document.getElementById('txtObservacion').value = "";
                modalObs.show();
            } else {
                if (confirm("¿Está seguro de aprobar este trámite?")) {
                    ejecutarPeticion(accion, "No");
                }
            }
        }

        function confirmarAccionConObservacion() {
            const obs = document.getElementById('txtObservacion').value.trim();
            if (obs === "") {
                alert("Debe ingresar una observación.");
                return;
            }
            modalObs.hide();
            ejecutarPeticion(accionPendiente, obs);
        }

        function ejecutarPeticion(accion, observacion) {
            fetch("{{ route('matpel.tramite.accion') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}" 
                },
                body: JSON.stringify({
                    accion: accion, 
                    numeroSolicitud: "{{ $dataTramite->ID_TRAMITE }}",
                    numeroInterno: "{{ $dataTramite->NUMERO_CONTROL_INTERNO }}",
                    proyectoId: "{{$dataProyecto->PROY_ID}}", 
                    observacion: observacion 
                })
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload();
            })
            .catch(() => alert("Error al procesar la solicitud"));
        }
    </script>
 

@endsection

@section('content')
<p hidden class="text-center" id="CoorProyecto">
    {{ $dataProyecto->PROY_UBICACION}}
</p>
<div class="col-sm-12 col-md-2">
    <a href="#" onclick="window.history.back()" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i
         class="fas fa-chevron-left"></i> &nbsp; Regresar
    </a>
</div>
<div class="ml-5 mt-3 mb-5 mr-5 card-body bg-white shadow-lg container-fluid my-4" style="heigth:100%">
        <!-- ===================== -->
        <!-- BLOQUE 1 ACCIONES DE APROBAR Y RECHAZAR -->
        <!-- ===================== -->
        <div class="row mb-4">
            <div class=" col-12">
                <div class="card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">

                        <!-- COLUMNA IZQUIERDA (TEXTOS) -->
                        <div class="d-flex flex-column">
                            <h2 class="font-weight-bold">
                                Registro de Trámite {{ $dataTramite->TIPO_ENTRADA }}
                            </h2>
                            <span class="text-muted">
                                {{ $dataTramite->NUMERO_CONTROL_INTERNO }}
                            </span>
                        </div>

                        <!-- COLUMNA DERECHA (BOTONES) -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-success rounded-3 px-4"
                                onclick="accionTramite('aprobar')">
                                Aprobar
                            </button>

                            <button class="btn btn-danger rounded-3 px-4"
                                onclick="accionTramite('observado')">
                                Rechazar
                            </button>
                            <!-- Botón para generar Google Doc (NUEVO) -->
                            <a href="{{ route('reporte.google-doc') }}" class="btn" target="_blank" style="padding-bottom: 10px; border-radius: 20px; background-color: #4285F4; display:none" title="Generar un documento editable en Google Docs">
                                <i class="fab fa-google-drive"></i>&nbsp;
                                Generar Google Doc
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
        <!-- ===================== -->
        <!-- BLOQUE 2 INFORMACIÓN DEL PROYECTO -->
        <!-- ===================== -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm p-4">
                    <!-- TABS -->
                    <ul class="nav nav-tabs mb-4" id="projectTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#infoGeneral" type="button">
                                Información general del proyecto
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#materiales" type="button">
                                Materiales Peligrosos
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#mercurio" type="button">
                                Compuesto de Mercurio
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#documentacion" type="button">
                                Facturas y Documentación
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sitios" type="button">
                                Sitios de Almacenamiento
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#vehiculos" type="button">
                                Vehiculos
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#conductores" type="button">
                                Conductores
                            </button>
                        </li>
                    </ul>
                    <!-- CONTENIDO TABS -->
                    <div class="tab-content">
                        <!-- TAB INFORMACIÓN GENERAL PROYECTO -->
                        <div class="tab-pane fade show active" id="infoGeneral" role="tabpanel">
                            <div class="row">
                                <!-- COLUMNA IZQUIERDA -->
                                <div class="col-md-6">
                                    <p><strong>Proyecto:</strong> {{ $dataProyecto->PROY_NOMBRE ?? 'TRAMITE DE MATERIALES PELIGROSOS' }}</p>
                                    <p><strong>Titular: </strong> {{ $dataTramite->NOMBRE_TITULAR ?? 'TITULAR DE TRAMITE DE MATERIALES PELIGROSOS' }}</p>
                                    <p><strong>Identificador:</strong> {{ $dataProyecto->PROY_INICIALIDENTIFICADOR ?? '-' }}{{$dataProyecto->PROY_IDENTIFICADOR ?? ' '}}-{{$dataProyecto->PROY_ANIOIDENTIFICADOR ?? ''}}</p>
                                    <p><strong>Monto:</strong> $ {{ number_format($dataProyecto->PROY_MONTO ?? 0, 2) }}</p>
                                    <p><strong>Departamento:</strong> {{ $dataProyecto->departamento ?? 'San Salvador' }}</p>
                                    <p><strong>Distrito:</strong> {{ $dataProyecto->distrito ?? 'San Salvador' }}</p>
                                    <hr>
                                    <p class="text-justify">
                                        <strong>Descripción del proyecto:</strong><br>
                                        {{ $dataProyecto->PROY_DESCRIPCION ?? 
                                        'TRAMITE DE MATERIALES PELIGROSOS' }}
                                    </p>
                                </div>
                                <!-- COLUMNA DERECHA -->
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-end mb-3">
                                        <a href="https://proximity.ambiente.gob.sv/html/mapproximity.php?id={{ $dataProyecto->PROY_ID }}" Target="_blank" class="btn btn-primary btn-lg">Verificar la proximidad de otros proyectos</a>
                                    </div>
                                    <div class="border rounded overflow-hidden" style="height: 420px;"-->
                                        <!-- MAPA -->
                                        <div id="map" style="width:100%; height:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- TAB PLACEHOLDERS -->
                        <!-- TAB MATERIALES-->
                        <div class="tab-pane fade" id="materiales" role="tabpanel">

                            @if(!empty($dataMateriales) && count($dataMateriales) > 0)

                                <div class="row g-3 mt-2">

                                    @foreach($dataMateriales as $index => $mat)

                                        <div class="col-12">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body">

                                                    <!-- HEADER -->
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div>
                                                            <h4 class="mb-1 fw-bold">
                                                                {{ $mat->NOMBRE_COMERCIAL ?? 'Material sin nombre comercial' }}
                                                            </h4>
                                                            <h5 class="mb-1 fw-bold">
                                                                Nombre Quimico: {{ $mat->DESCRIPCION_MATERIAL ?? 'N/D'}}
                                                            </h5>
                                                            <small class="text-muted">
                                                                CAS: {{ $mat->NUMERO_CAS ?? 'N/D' }} |
                                                                ONU: {{ $mat->NUMERO_ONU ?? 'N/D' }}
                                                            </small>
                                                        </div>

                                                        <span class="badge bg-danger-subtle text-danger border">
                                                            Material Peligroso
                                                        </span>
                                                    </div>

                                                    <!-- CONTENIDO -->
                                                    <div class="row small">

                                                        <div class="col-md-4">
                                                            <p><strong>Proveedor / Exportador:</strong><br>
                                                                {{ $mat->NOMBRE_EXPORTADOR ?? '-' }}
                                                            </p>
                                                            <p><strong>Origen:</strong> {{ $mat->LUGAR_ORIGEN ?? '-' }}</p>
                                                            <p><strong>Destino:</strong> {{ $mat->LUGAR_DESTINO ?? '-' }}</p>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <p><strong>Cantidad a importar:</strong>
                                                                {{ $mat->CANTIDAD_IMPORTAR ?? 0 }}
                                                                {{ $mat->UNIDAD_MEDIDA ?? '' }}
                                                            </p>
                                                            <p><strong>Peso neto:</strong>
                                                                {{ $mat->PESO_NETO ?? 0 }} {{ $mat->UNIDAD_MEDIDA ?? ''}}
                                                            </p>
                                                            <p><strong>Capacidad del envase:</strong>
                                                                {{ $mat->CAPACIDAD_ENVASE ?? '-' }}
                                                            </p>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <p><strong>Tipo y tamaño de envase:</strong>
                                                                {{ $mat->TIPO_ENVASE_EMBALAJE ?? '-' }}
                                                            </p>
                                                            <p><strong>Vía de Importación:</strong>
                                                                {{ $mat->TRANSPORTE ?? '-' }}
                                                            </p>
                                                            <p><strong>Fecha de importación:</strong>
                                                                {{ $mat->FECHA_IMPORTACION ?? '-' }}
                                                            </p>
                                                        </div>

                                                    </div>

                                                    <!-- FOOTER -->
                                                    <hr class="my-3">

                                                    <div class="d-flex flex-wrap gap-2">

                                                        @if(str_starts_with($mat->ADJUNTO_DATOS_SEGURIDAD, 'JVBER'))
                                                            <button class="btn btn-outline-primary btn-sm" onclick="verPdfMsds('{{$mat->ID_MATERIAL}}')">
                                                                Hoja de Datos de Seguridad
                                                            </button>

                                                        @else
                                                            <span class="text-muted">Hoja De Datos De Seguridad No Disponible</span>
                                                        @endif

                                                        @if(!empty($mat->ADJUNTO_CARACTERIZACION_MAT))
                                                            <button class="btn btn-outline-secondary btn-sm">
                                                                Caracterización del Material
                                                            </button>
                                                        @endif

                                                        @if(!empty($mat->ADJUNTO_INF_ADICIONAL))
                                                            <button class="btn btn-outline-dark btn-sm">
                                                                Información adicional
                                                            </button>
                                                        @endif

                                                        <span class="ms-auto text-muted small">
                                                            Valor FOB: ${{ number_format($mat->VALOR_FOB ?? 0, 2) }}
                                                        </span>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="alert alert-light border mt-3 text-center">
                                    No se han registrado materiales peligrosos para este trámite.
                                </div>

                            @endif

                        </div>
                        <!-- TAB COMPUESTO DE MERCURIO -->
                        <div class="tab-pane fade" id="mercurio" role="tabpanel">
                            @if(!empty($dataMercurio) && count($dataMercurio) > 0)

                                <div class="table-responsive mt-4">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 5%">#</th>
                                                <th style="width: 35%">Proceso</th>
                                                <th style="width: 30%">Nombre de la empresa</th>
                                                <th style="width: 30%">Ubicación</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($dataMercurio as $index => $mercurio)
                                                <tr>
                                                    <td class="text-center fw-semibold">
                                                        {{ $index + 1 }}
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold text-dark">
                                                            {{ $mercurio->PROCESO ?? '-' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $mercurio->NOMBRE ?? '-' }}
                                                    </td>
                                                    <td>
                                                        {{ $mercurio->UBICACION ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- INFO LEGAL / ALERTA -->
                                <div class="alert alert-warning mt-3 small">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                    La información relacionada con compuestos de mercurio está sujeta a control especial según normativa ambiental vigente.
                                </div>

                            @else
                                <!-- SIN REGISTROS -->
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                                    No se ha registrado información de compuestos de mercurio para este trámite.
                                </div>
                            @endif
                        </div>

                        <!-- TAB DOCUMENTACION -->
                        <div class="tab-pane fade" id="documentacion" role="tabpanel">                        
                            <div class="mt-3 table-responsive">
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th># Factura</th>
                                            <th>Fecha</th>
                                            <th>Valor FOB</th>
                                            <th>Documento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($dataFactura as $factura)
                                            <tr>
                                                <td>{{ $factura->ID_FAC }}</td>
                                                <td>{{ $factura->NUMERO_FACTURA }}</td>
                                                <td>{{ \Carbon\Carbon::parse($factura->FECHA_FACTURA)->format('d/m/Y') }}</td>
                                                <td>${{ number_format($factura->VALOR_FOB, 2) }}</td>
                                                <td>
                                                    @if(str_starts_with($factura->ADJUNTO_FACTURA, 'JVBER'))
                                                        <button class="btn btn-sm btn-primary"
                                                            onclick="verPdf('{{ $factura->ID_FACTURA }}')">
                                                            Ver PDF
                                                        </button>
                                                    @else
                                                        <span class="text-muted">No disponible</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">
                                                    No hay facturas asociadas
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- TAB Sitios de Almacenamiento -->
                        <div class="tab-pane fade" id="sitios" role="tabpanel">

                            @if(!empty($dataSitioAlmacen) && count($dataSitioAlmacen) > 0)
                                @foreach($dataSitioAlmacen as $sitio)
                                    <div class="card mt-3 shadow-sm">
                                        <div class="card-body">

                                            <h4 class="fw-bold mb-3">Información del Sitio de Almacenamiento</h4>

                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <small class="text-muted">Almacenador</small>
                                                    <p class="mb-0 fw-semibold">{{ $sitio['ALMACENADOR'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">Resolución</small>
                                                    <p class="mb-0">{{ $sitio['RES_SITIO'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">NIT</small>
                                                    <p class="mb-0">{{ $sitio['TITU_NIT'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">Teléfono</small>
                                                    <p class="mb-0">{{ $sitio['TELEFONO'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">Correo</small>
                                                    <p class="mb-0">{{ $sitio['CORREO'] }}</p>
                                                </div>

                                                <div class="col-12">
                                                    <small class="text-muted">Dirección</small>
                                                    <p class="mb-0">{{ $sitio['DIRECCION'] }}</p>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="mt-3 text-muted">No existen sitios de almacenamiento registrados.</p>
                            @endif

                        </div>

                        <!-- TAB Vehiculos -->
                        <div class="tab-pane fade" id="vehiculos" role="tabpanel">

                            @if(!empty($dataVehiculo) && count($dataVehiculo) > 0)
                                @foreach($dataVehiculo as $vehiculo)
                                    <div class="card mt-3 shadow-sm">
                                        <div class="card-body">

                                            <h4 class="fw-bold mb-3">Información del Vehículo</h4>

                                            <div class="row g-3">

                                                <div class="col-md-4">
                                                    <small class="text-muted">Placa</small>
                                                    <p class="mb-0 fw-semibold">{{ $vehiculo['PLACA'] }}</p>
                                                </div>

                                                <div class="col-md-4">
                                                    <small class="text-muted">Capacidad</small>
                                                    <p class="mb-0">
                                                        {{ $vehiculo['CAPACIDAD'] ?: 'No especificada' }}
                                                    </p>
                                                </div>

                                                <div class="col-md-4">
                                                    <small class="text-muted">Tipo de Vehículo</small>
                                                    <p class="mb-0">{{ $vehiculo['ID_TIPOV'] }}</p>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="mt-3 text-muted">No existen vehículos registrados.</p>
                            @endif

                        </div>

                        <!-- TAB Conductores -->
                        <div class="tab-pane fade" id="conductores" role="tabpanel">

                            @if(!empty($dataConductores) && count($dataConductores) > 0)
                                @foreach($dataConductores as $conductor)
                                    <div class="card mt-3 shadow-sm">
                                        <div class="card-body">

                                            <h4 class="fw-bold mb-3">Información del Conductor</h4>

                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <small class="text-muted">Nombre Completo</small>
                                                    <p class="mb-0 fw-semibold">{{ $conductor['NOMBRE_CONDUCTOR'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">DUI</small>
                                                    <p class="mb-0">{{ $conductor['NUMERO_DUI'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">Licencia</small>
                                                    <p class="mb-0">{{ $conductor['NUMERO_LICENCIA'] }}</p>
                                                </div>

                                                <div class="col-md-6">
                                                    <small class="text-muted">Adjuntos</small>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ $conductor['ADJUNTO_DUI'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                            Ver DUI
                                                        </a>
                                                        <a href="{{ $conductor['ADJUNTO_LICENCIA'] }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                                            Ver Licencia
                                                        </a>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="mt-3 text-muted">No existen conductores registrados.</p>
                            @endif

                        </div>

                    </div>
                    <!-- MODAL DE VISUALIZACION DE DOCUMENTO -->
                    <div class="modal fade" id="pdfModal" tabindex="-1">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Documento PDF</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body" style="height:80vh">
                                    <iframe id="pdfViewer"
                                            style="width:100%; height:100%; border:none;">
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- MODAL DE OBSERVACION DE TRAMITE -->
                     <div class="modal fade" id="modalObservacion" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Observar Trámite</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="txtObservacion" class="form-label">Indique el motivo de la observación:</label>
                                    <textarea id="txtObservacion" class="form-control" rows="4" placeholder="Escriba aquí..."></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="button" class="btn btn-warning" onclick="confirmarAccionConObservacion()">Enviar Observación</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
          
</div>
@endsection