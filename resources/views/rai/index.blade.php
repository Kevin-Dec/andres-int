@extends('layouts.template')
@section('pretittle')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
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
            const redireccion = '{{ route('ventanilla_verificacion_proyectos.index') }}';

            $.ajaxSetup({
                headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
            });



         function AceptarCategorizacion_dev() { // Ya no necesitamos el parámetro 'url-'
    Swal.fire({
        title: '¿Está seguro de aceptar esta categorización?',
        text: 'Esta acción es definitiva. El sistema procederá a:\n\n- Asignar el Identificador Oficial del Proyecto (NFA).\n- Generar la Nota de Categorización y prepararla para el proceso de firma electrónica.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, aceptar y asignar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostramos una alerta de carga mientras el formulario se envía
            LoadingAlert();
            
            // En lugar de AJAX, localizamos el formulario por su ID y lo enviamos.
            // El navegador se encargará del resto.
            document.getElementById('formAceptarCategorizacion').submit();
        }
    });
}   

        function AceptarCategorizacion(url) {
        Swal.fire({
          title: '¿Está seguro de aceptar esta categorización?',
          text: 'Esta acción es definitiva. El sistema procederá a:\n\n- Asignar el Identificador Oficial del Proyecto (NFA).\n- Generar la Nota de Categorización y prepararla para el proceso de firma electrónica.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Sí, aceptar y asignar',
          cancelButtonText: 'Cancelar'
        }).then((result) => {
          if (result.isConfirmed) {
            LoadingAlert();
            $.ajax({
              url: url,
              method: 'POST', // Usamos POST como definimos en la ruta
              data: {
                  // Enviamos el token CSRF, es crucial para las peticiones POST en Laravel
                  _token: $('meta[name="csrf-token"]').attr('content') 
              },
              success: function (response) {
                Swal.close();
                
                // Redirigir a la página principal de ventanilla
                window.location.href = redireccion;

                Swal.fire({
                  title: '¡Éxito!',
                  text: 'El proyecto ha sido aceptado y se le ha asignado un identificador.',
                  icon: 'success'
                });
              },
              error: function () {
                Swal.fire('Error', 'Ocurrió un problema al procesar la solicitud.', 'error');
              }
            });
          }
        });
      }


            function AprobarProyectoCategoria(url) {
                Swal.fire({
                    title: '¿Está seguro?',
                    text: 'Al aprobar este proyecto el usuario podrá agregar la documentación técnica y legal para proyectos(N2 y N3) y/o se le emitirá  NOTA para proyectos N1',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        LoadingAlert();
                        $.ajax({
                            url: url,
                            method: 'GET',
                            success: function (response) {
                            Swal.close();

                            window.location.href = redireccion;
                            Swal.fire({
                                title: 'Éxito',
                                text: '¡Proceso realizado correctamente!',
                                icon: 'success'
                             });

                            },
                            error: function () {
                                Swal.fire('Error', 'Ocurrió un problema al procesar la solicitud.', 'error');
                            }
                        });
                    }
                });
            }


             // Obtenemos el conteo desde PHP
    var revisionesActuales = {{ $conteoRevisiones ?? 0 }};
    var maxRevisiones = 5;

    function RechazarProyectoCategoria(url) {
        
        let titulo = '¿Está seguro de rechazar?';
        let texto = 'Al rechazar el proyecto se le enviará al usuario la observación y se habilitará la edición.';
        let icono = 'warning';
        let confirmColor = '#3085d6';
        let confirmText = 'Sí, enviar observaciones';

        // LÓGICA CRÍTICA: Si ya tiene 4 o más revisiones, la siguiente (la 5ta) bloquea el proyecto.
        if (revisionesActuales >= (maxRevisiones - 1)) {
            titulo = '¡ADVERTENCIA DE NO ADMISIÓN!';
            texto = 'ATENCIÓN: Este proyecto ha alcanzado el límite de revisiones. \n\nAl realizar este rechazo, el sistema marcará el proyecto automáticamente como "NO ADMITIDO" (Estado 9). \n\nEsta acción NO se puede deshacer y el usuario deberá iniciar un trámite nuevo.';
            icono = 'error'; // Icono rojo
            confirmColor = '#d33'; // Botón rojo
            confirmText = 'Sí, NO ADMITIR PROYECTO';
        }

        Swal.fire({
            title: titulo,
            text: texto,
            icon: icono,
            input: 'textarea',
            inputLabel: 'Observación técnica',
            inputPlaceholder: 'Ingrese detalladamente las razones...',
            inputAttributes: {
                'aria-label': 'Ingrese la razón del rechazo'
            },
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: confirmText,
            cancelButtonText: 'Cancelar',
            preConfirm: (observacion) => {
                if (!observacion) {
                    Swal.showValidationMessage('Es obligatorio ingresar una observación');
                }
                return observacion;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                LoadingAlert();
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        observacion: result.value,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        Swal.close();
                        
                        // Mensaje diferenciado según el resultado
                        let msgTitulo = 'Observaciones enviadas';
                        let msgTexto = 'El proyecto ha sido devuelto para subsanación.';
                        
                        if (revisionesActuales >= (maxRevisiones - 1)) {
                            msgTitulo = 'Proyecto NO ADMITIDO';
                            msgTexto = 'Se ha ejecutado el bloqueo automático del proyecto por límite de revisiones.';
                        }

                        Swal.fire({
                            title: msgTitulo,
                            text: msgTexto,
                            icon: 'success'
                        }).then(() => {
                             window.location.href = redireccion;
                        });
                    },
                    error: function () {
                        Swal.fire('Error', 'Ocurrió un problema al procesar la solicitud.', 'error');
                    }
                });
            }
        });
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
            const modal = document.getElementById('modalVerComentario');
            modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const comentario = button.getAttribute('data-comentario') || '';
            document.getElementById('comentarioUsuario').textContent = comentario;

            });
        </script>

        <script>
            const modalObservacion = document.getElementById('modalUltimaObservacion');
            modalObservacion.addEventListener('show.bs.modal', function (event) {
            const buttonObservacion = event.relatedTarget;
            const obs = buttonObservacion.getAttribute('data-observacion') || '';
            document.getElementById('observacion').textContent = obs;

            });
        </script>


<style>
    /* Rotación del icono al abrir/cerrar */
        .btn[aria-expanded="true"] .transition-icon {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
    }
    .btn[aria-expanded="false"] .transition-icon {
        transform: rotate(0deg);
        transition: transform 0.3s ease;
    }

    /* Efecto hover suave en el encabezado */
    .card-header button:hover {
        background-color: #f8f9fa;
    }
</style>

@endsection

@section('content')

<div class="col-sm-12 col-md-2">
    <a href="#" onclick="window.history.back()" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i
         class="fas fa-chevron-left"></i> &nbsp; Regresar
    </a>
</div>

<div class="ml-5 mt-3 mb-5 mr-5 card-body bg-white shadow-lg container-fluid" style="heigth:100%">
    <div class="col-12 row">
        <div class="col-12 m-0 p-0 row mt-3 mb-3">
            <div class=" d-flex justify-content-between col-12">
                <div class="mb-3">
                    <h2 class="font-weight-bold">Resultados Obtenidos</h2>
                    <div class="row mb-3 align-items-center tooltip-container">
                    <div class="col-md-3 text-md-end">
                        <label class="form-label fw-bold">Etapas consideradas para el proyecto:</label>
                    </div>
                    <div class="col-md-8">
                        <!-- Preparación del terreno -->
                        <div class="form-check form-check-inline custom-checkbox">
                            <input
                                class="form-check-input custom-control-input"
                                type="checkbox"
                                id="requierePreparacionTerreno"
                                name="requierePreparacionTerreno"
                                value="1"
                                @if($datosGenerales->RPREPARACION_TERRENO == 1) checked @endif
                                disabled
                            >
                            <label class="form-check-label custom-control-label" for="requierePreparacionTerreno">Ubicación</label>
                        </div>

                        <!-- Construcción -->
                        <div class="form-check form-check-inline custom-checkbox">
                            <input
                                class="form-check-input custom-control-input"
                                type="checkbox"
                                id="requiereConstruccion"
                                name="requiereConstruccion"
                                value="1"
                                @if($datosGenerales->RCONSTRUCCION == 1) checked @endif
                                disabled
                            >
                            <label class="form-check-label custom-control-label" for="requiereConstruccion">Funcionamiento</label>
                        </div>

                        <!-- Cierre -->
                        <div class="form-check form-check-inline custom-checkbox">
                            <input
                                class="form-check-input custom-control-input"
                                type="checkbox"
                                id="cierre"
                                name="cierre"
                                value="1"
                                @if($datosGenerales->CIERRE == 1) checked @endif
                                disabled
                            >
                            <label class="form-check-label custom-control-label" for="cierre">Cierre</label>
                        </div>
                    </div>
                </div>

                </div>

                @if($datosGenerales->PROY_IDMODF != null)
                    <div class="alert alert-info d-flex align-items-center justify-content-between rounded shadow-sm p-3">
                        <div>
                            <h5 class="font-weight-bold mb-2">Este proyecto es una modificación de:</h5>
                        </div>&nbsp;&nbsp;&nbsp;&nbsp;
                        <div>
                            <p class="mb-0">
                                <strong>{{ $proyectoModificacion->PROY_INICIALIDENTIFICADOR }}{{ $proyectoModificacion->PROY_IDENTIFICADOR }}-{{ $proyectoModificacion->PROY_ANIOIDENTIFICADOR }}</strong>
                            </p>
                        </div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <div>
                            <a href="{{ route('proyectos.detalle', [$proyectoModificacion->PROY_ID]) }}" class="btn btn-warning text-white" data-toggle="tooltip" title="Verificar">
                                Verificar proyecto
                            </a>
                        </div>
                    </div>
                @endif


                <div hidden class="font-weight-bold justify-content-end">
                    <h1>Valor ISA<span class="badge bg-warning rounded-pill heartBeat"><strong
                                id="sumatoriaTotalISA">4</strong></span></h1>
                </div>

                <div class="font-weight-bold justify-content-end">
                    @if( $datosGenerales->ESTP_ID == 7)

                        
                    
                    
                        



                            <!-- Alerta de Conteo (Ya la tienes) -->
<!-- ACORDEÓN MEJORADO -->
<!-- BLOQUE COMPACTO: ALERTA + BOTÓN MODAL -->
@if(isset($conteoRevisiones) && $conteoRevisiones > 0)
    <div class="alert {{ $conteoRevisiones >= 4 ? 'alert-danger' : 'alert-warning' }} shadow-sm d-flex justify-content-between align-items-center mb-4" role="alert" style="border-radius: 10px;">
        
        <!-- Lado Izquierdo: Información Crítica -->
        <div class="d-flex align-items-center">
            <div class="mr-3 p-2 bg-white rounded-circle text-{{ $conteoRevisiones >= 4 ? 'danger' : 'warning' }}">
                <i class="fas fa-history fa-2x"></i>
            </div>
            <div>
                <h5 class="alert-heading font-weight-bold mb-0">
                    Historial de Revisiones: {{ $conteoRevisiones }} / 5
                </h5>
                <p class="mb-0 small">
                    @if($conteoRevisiones >= 4)
                        <strong>¡ADVERTENCIA CRÍTICA!</strong> El próximo rechazo resultará en la <u>NO ADMISIÓN</u> del proyecto.
                    @else
                        El proyecto ha sido devuelto para subsanación {{ $conteoRevisiones }} veces.
                    @endif
                </p>
            </div>
        </div>

        <!-- Lado Derecho: Botón para abrir Modal -->
        <div>
            <button type="button" class="btn btn-{{ $conteoRevisiones >= 4 ? 'light' : 'dark' }} btn-sm font-weight-bold px-3 py-2 rounded-pill shadow-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalHistorialRechazos">
                <i class="fas fa-eye mr-1"></i> Ver Detalles
            </button>
        </div>
    </div>
@endif




                    {{-- ▼▼▼ NUEVO BOTÓN (MODIFICADO PARA DEPURACIÓN) ▼▼▼ --}}


                        {{-- ▼▼▼ NUEVO BOTÓN. ▼▼▼ --}}
                        <button class="btn btn-primary text-white rounded-3" style="border-radius: 20px; display:none"
                            onclick="AceptarCategorizacion('{{ route('categorizacion.aceptar-asignar') }}')">
                            Aceptar categorización
                        </button>&nbsp;

                        <button   class="btn btn-success text-white rounded-3" style="border-radius: 20px"
                            onclick="AprobarProyectoCategoria('{{ route('notificar.aprobacion-proyecto')}}')">Aprobar
                        </button>&nbsp;

                        <button class="btn btn-danger text-white rounded-3" style="border-radius: 20px;"
                            onclick="RechazarProyectoCategoria('{{ route('notificar.rechazo-proyecto')}}')">Rechazar
                        </button>

                    @endif &nbsp;&nbsp;


                    <a   href="{{ route('reporte.pdf')}}" class="btn text-white heartBeat"  target="_blank" style="padding-bottom: 10px;border-radius:20px;background-color: #030F4F;" >
                        <i class="fas fa-file-pdf"></i>&nbsp;
                        Descargar Reporte.
                    </a>

                    <!-- Botón para generar Google Doc (NUEVO) -->
                    <a href="{{ route('reporte.google-doc') }}" class="btn text-white" target="_blank" style="padding-bottom: 10px; border-radius: 20px; background-color: #4285F4; display:none" title="Generar un documento editable en Google Docs">
                        <i class="fab fa-google-drive"></i>&nbsp;
                        Generar Google Doc
                    </a>



                </div>
            </div>&nbsp;&nbsp;
            <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
        </div>
    </div>

    <div class="col-md-12 prueba row">
        <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 ">
            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h6 class="card-title mt-3">Indice de la Naturaleza de la Actividad</h6>
                            <p class="card-text" style="color: #030F4F">INA</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                    <button class="btn sidenav-dark text-white" style="border-radius: 20px"
                                        onclick="LoadPage('{{route('cargar-escenarios-ina')}}')">Editar
                                    </button>
                                @endif
                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$inaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">+</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Indice de Significancia Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">ISA</p>
                            <div class="col-md-6 mb-3">
                                <button class="btn btn-warning text-white" style="border-radius: 20px"
                                    onclick="redirigirMapa()">Verificar</button>
                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$isaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">+</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Indice de Potencial de Impacto Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">PIA</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1)
                                    <button hidden class="btn sidenav-dark text-white" style="border-radius:20px"
                                    onclick="LoadPage('{{route('pia.index')}}')">Editar
                                    </button>
                                @endif

                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$piaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">=</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Relevancia de Impacto Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">RIA</p>
                            <div class="col-md-6 mb-3">
                                <button hidden class="btn sidenav-dark text-white rounded-3"
                                    onclick="LoadPage('{{route('pia.index')}}')">Editar</button>
                            </div>
                            <div class="col-md-6">
                                Resultado
                                <h1><strong class="index-value">{{$ria}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">=</div>

            <div class="card-container">
                <div class="card h-100 text-white" style="background-color: #030F4F">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Categorización Ambiental de proyecto</h5>
                            <p class="card-text">Categoría</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                    <button class="btn btn-success text-white rounded-3" style="border-radius: 20px"
                                        onclick="MakeRequestData('{{route('agregar.titularidad', [0])}}', '#modal-content', true, '#BigModalInfo')">Continuar
                                        proceso
                                    </button>
                                @endif

                                @if($seguimientoCategorizacion->PRESENTAR_INFORMACION == 1 && $datosGenerales->ESTP_ID == 2)
                                    <button hidden class="btn btn-success text-white rounded-3 heartBeat" style="border-radius: 20px;"
                                       onclick="confirmarPresentacion('{{ route('presentar.info') }}')">Presentar <br>información
                                    </button>
                                @endif
                            </div>
                            <div class="col-md-6">
                                Resultado
                                <h1><strong class="index-value"
                                        >{{$categorizacion}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </br>

    <div class="col-xl-12 col-lg-12 col-md-12 col-xs-1 p-0 m-0">
        <div class="card my-2 h-100">
            <div class="card-body p-3">
                <!-- Inicio de las pestañas -->
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="detalle-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#detalle" type="button" role="tab" aria-controls="detalle"
                            aria-selected="true"><strong>Información general <br> del proyecto</strong>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reporte-tab" style="color: #030F4F" data-bs-toggle="tab" data-bs-target="#reporte"
                            type="button" role="tab" aria-controls="reporte" aria-selected="false"><strong>Detalle <br> de indices</strong>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documentos-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#documentos" type="button" role="tab" aria-controls="documentos"
                            aria-selected="false"><strong>Documentacion técnica <br> requerida</strong>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="requisitos-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#requisitos" type="button" role="tab" aria-controls="requisitos"
                            aria-selected="false"><strong>Requisitos Legales <br> y Factibilidades</strong>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="estudio-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#estudio" type="button" role="tab" aria-controls="estudio"
                            aria-selected="false"><strong>Estudio de Impacto <br> Ambiental</strong>
                        </button>
                    </li>

                    @if(in_array(46, Session::get('privilegios')))
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="calculadora-tab" style="color: #030F4F" data-bs-toggle="tab"
                                data-bs-target="#calculadora" type="button" role="tab" aria-controls="calculadora"
                                aria-selected="false"><strong>Calculadora <br>compensación ambiental</strong>
                            </button>
                        </li>
                    @endif

                </ul>
                <!-- Contenido de las pestañas -->
                <div class="tab-content" id="myTabContent">
                    <!-- Pestaña: Detalle del Proyecto -->
                    <div class="tab-pane fade show active" id="detalle" role="tabpanel"
                        aria-labelledby="detalle-tab">
                        <div class="row">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center">
                                    <h5 hidden class="m-0" style="color: #030F4F"><b>Detalle de proyecto</b></h5>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end me-2">
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                <button class="btn sidenav-dark text-white" style="border-radius: 20px;margin-top:7px;margin-bottom:7px"
                                    onclick="LoadPage('{{route('categorizacion.generales-form' ,[2,$datosGenerales->PROY_ID])}}')">
                                    Editar
                                  </button>
                                @endif

                                <form action="#" method="POST" class="ms-2">
                                    @csrf
                                    <input type="hidden" name="IdProyecto" value="prueba">
                                    <button hidden class="btn colorSea text-white" href="#" formtarget="_blank">
                                        <i class="fas fa-cloud-download-alt"></i>&nbsp;&nbsp;Documento
                                    </button>

                                </form>
                            </div>
                            <hr hidden class="sidebar-divider colorSea col-12 ms-0 mt-2">

                            <div class="col-lg-6">
                                <div class="ps-3 pe-3 pt-1 pb-3">
                                    <div class="p-1">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12">
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_NOMBRE }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Identificador:</span>&nbsp;
                                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                                       PROY-{{ $datosGenerales->PROY_ID }}
                                                    @else
                                                        {{$datosGenerales->PROY_INICIALIDENTIFICADOR}}{{$datosGenerales->PROY_IDENTIFICADOR}}-{{$datosGenerales->PROY_ANIOIDENTIFICADOR}}
                                                    @endif

                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Monto:</span>&nbsp; $
                                                    {{ $datosGenerales->PROY_MONTO }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Departamento:</span>&nbsp;
                                                    {{ $departamento->DEPA_NOMBRE }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Distrito:</span>&nbsp;
                                                    {{ $municipio->MUNI_NOMBRE }}
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Área del proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->AREA }} m<sup>2</sup>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Descripción del proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_DESCRIPCION }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Dirección:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_DIRECCION }}
                                                </div>
                                                <div hidden class="mb-2">
                                                    <span class="fw-bold fs-5">Tipo Proyecto:</span>&nbsp; Sector de
                                                    prueba
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
            <div class="text-center mt-3">
                <a href="https://proximity.ambiente.gob.sv/html/mapproximity.php?id={{ $datosGenerales->PROY_ID }}" Target="_blank" class="btn btn-primary btn-lg">Verificar la proximidad de otros proyectos</a>
            </div>
            <div class="card-body p-0" id="map" style="height: 400px; border-radius: 8px;">
                <!-- Aquí se inicializaría el mapa con JavaScript -->
            </div>
        </div>

                        </div>
                    </div>
                    <!-- Pestaña: Reporte -->
                    <!-- Pestaña: Reporte -->
                    <div class="tab-pane fade" id="reporte" role="tabpanel" aria-labelledby="reporte-tab">
                      <div class="row">
                          <div class="col-12">
                              <!-- Subtabs para los índices -->
                              <ul class="nav nav-pills mb-3" id="subtab-indices" role="tablist">
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link active" id="sub-naturaleza-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-naturaleza" type="button" role="tab"
                                          aria-controls="sub-naturaleza" aria-selected="true">
                                          Índice naturaleza actividad
                                      </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="sub-potencial-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-potencial" type="button" role="tab"
                                          aria-controls="sub-potencial" aria-selected="false">
                                          Índice potencial impacto ambiental
                                      </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="sub-significancia-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-significancia" type="button" role="tab"
                                          aria-controls="sub-significancia" aria-selected="false">
                                          Índice significancia ambiental
                                      </button>
                                  </li>
                              </ul>

                              <!-- Contenido de los subtabs -->
                              <div class="tab-content" id="subtab-indices-content">
                                  <!-- Subtab: Índice naturaleza actividad -->
                                  <div class="tab-pane fade show active" id="sub-naturaleza" role="tabpanel"
                                      aria-labelledby="sub-naturaleza-tab">
                                      <div class="reporte-container">
                                          @foreach ($detalleIna as $item)
                                              <div class="actividad">
                                                  <div class="actividad-header">
                                                      <div>
                                                          {{ $item['ACTIVIDAD'] }}<br>
                                                          <small>Grupo: {{ $item['GRUPO'] }} | Clase: {{ $item['CLASE'] }}</small>
                                                      </div>
                                                      <div hidden>ID_INA: {{ $item['ID_INA'] }}</div>
                                                  </div>

                                                  <div class="actividad-body">
                                                      @if ($item['tipo'] === 'con_indices')
                                                          @foreach ($item['indices'] as $indice)
                                                              <div class="indice-row">
                                                                  <span>{{ $indice['INDICE'] }}</span>
                                                                  <span class="badge-info">Ponderación: {{ $indice['PONDERACION'] }}</span>
                                                              </div>
                                                          @endforeach
                                                      @elseif ($item['tipo'] === 'valor_directo')
                                                          <div class="texto-italic">Valor calculado directamente</div>
                                                          <div class="badge-success">Ponderacion: {{ $item['VALOR'] }}</div>
                                                      @endif
                                                  </div>
                                              </div>
                                          @endforeach
                                      </div>
                                  </div>

                                  <!-- Subtab: Índice potencial impacto ambiental -->
                                  <div class="tab-pane fade" id="sub-potencial" role="tabpanel" aria-labelledby="sub-potencial-tab">
                                    <div class="row">
                                      <div class="col-12">
                                          <div class="reporte-container">
                                              @foreach ($detallePia as $categoria => $escenarios)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>CEIA: {{ $categoria }}</strong>
                                                          </div>
                                                      </div>

                                                      <div class="actividad-body">
                                                          @foreach ($escenarios as $escenario)
                                                                    @if( $escenario['VALOR'] > 1)
                                                                        <div class="indice-row-marcar">
                                                                            <span><strong>{{ $escenario['ESCENARIO'] }}</strong></span>
                                                                            <span class="badge-info text-white" style="background-color: #030F4F">Ponderación: {{ $escenario['VALOR'] }}</span>
                                                                        </div>
                                                                    @else
                                                                        <div class="indice-row" >
                                                                            <span>{{ $escenario['ESCENARIO'] }}</span>
                                                                            <span class="badge-info">Ponderación: {{ $escenario['VALOR'] }}</span>
                                                                        </div>
                                                                    @endif
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @endforeach
                                          </div>
                                      </div>
                                  </div>

                                  </div>

                                  <!-- Subtab: Índice significancia ambiental -->
                                  <div class="tab-pane fade" id="sub-significancia" role="tabpanel" aria-labelledby="sub-significancia-tab">
                                    <div class="row">
                                      <div class="col-12">
                                          {{-- CONSERVAN ATRIBUTOS DEL PAISAJE --}}
                                          <h6 class="mt-4" style="color: #030F4F">CONSERVAN ATRIBUTOS DEL PAISAJE</h6>
                                          <div class="reporte-container">
                                              @forelse ($conservanIsa as $categoria => $items)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>{{ $categoria }}</strong>
                                                          </div>
                                                      </div>

                                                      <div class="actividad-body">
                                                          @foreach ($items as $item)
                                                              <div class="indice-row">
                                                                  <span><strong>Subactividad:</strong> {{ $item->SUBACTIVIDAD }}</span>
                                                                  <span class="badge-info">Área polígono: {{ $item->AREA }}</span>
                                                                  <span class="badge-info">% Área : {{ $item->PORCENTAJE_AREA }}</span>
                                                                  <span class="badge-info">Ponderación: {{ $item->VALOR }}</span>
                                                              </div>
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @empty
                                                  <div class="alert" style="background-color: #F0F0F0">No se aplicó este criterio.</div>
                                              @endforelse
                                          </div>

                                          {{-- NO CONSERVAN ATRIBUTOS DEL PAISAJE --}}
                                          <h6 class="mt-5" style="color: #030F4F">NO CONSERVAN ATRIBUTOS DEL PAISAJE</h6>
                                          <div class="reporte-container">
                                              @forelse ($noConservanIsa as $categoria => $items)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>{{ $categoria }}</strong>
                                                          </div>
                                                      </div>

                                                      <div class="actividad-body">
                                                          @foreach ($items as $item)
                                                              <div class="indice-row">
                                                                  <span class="badge-info">Área polígono: {{ $item->AREA }}</span>
                                                                  <span class="badge-info">% Área: {{ $item->PORCENTAJE_AREA }}</span>
                                                                  <span class="badge-info">Ponderación<noscript></noscript>: {{ $item->VALOR }}</span>
                                                              </div>
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @empty
                                                  <div class="alert" style="background-color: #F0F0F0">No se aplicó este criterio.</div>
                                              @endforelse
                                          </div>
                                      </div>
                                  </div>

                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <!-- Pestaña: Documentos Requeridos -->
                    <div class="tab-pane fade" id="documentos" role="tabpanel" aria-labelledby="documentos-tab">
                        <div class="row">
                            @if($datosGenerales->CATE_ID !=1)
                                <div class="col-12">
                                        @forelse ($documentosTecnicos as $aspecto => $items)
                                        <div class="mb-5 p-3 bg-white rounded-4 shadow-sm">
                                            <div class="actividad">
                                                <div class="actividad-header border-bottom pb-2 mb-3">
                                                    <strong class="fs-5" style="color: #030F4F">ASPECTO: {{ $aspecto }}</strong>
                                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1 && $datosGenerales->ESTP_ID !=7)
                                                            {{-- Acciones --}}
                                                            <div  class="d-flex align-items-center gap-3 mt-3 mt-md-0">
                                                                @php
                                                                $idAsam = $items->first()->ID_ASAM ?? null;
                                                                $estadoDoc = $items->first()->ID_ESTADO_DOC ?? null;
                                                                $comentario = $items->first()->COMENTARIOS_USUARIO ?? null;
                                                                $observacion = $items->first()->COMENTARIOS_REVISION ?? null;
                                                                @endphp

                                                                @if ($observacion != null)
                                                                    {{-- Botón ver comentario --}}
                                                                    <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalUltimaObservacion"
                                                                            data-identificador="{{$idAsam}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-observacion="{{$observacion}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Última observación</span>
                                                                    </button>
                                                                @endif

                                                                @if ($estadoDoc == 4)
                                                                    {{-- Botón ver comentario --}}
                                                                    <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalVerComentario"
                                                                            data-identificador="{{$idAsam}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-comentario="{{$comentario}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Ver observacion</span>
                                                                    </button>
                                                                @endif

                                                                {{-- Botón subir --}}
                                                                @if($estadoDoc !==3 && $estadoDoc !==5)
                                                                    <button class="btn btn-success rounded-pill d-flex align-items-center gap-2 px-3 py-2 text-white" style="background-color: #030F4F"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalSubirDocumento"
                                                                            data-identificador="{{$idAsam}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-nombredoc="{{$aspecto}}">
                                                                            <i class="fas fa-cloud-upload-alt"></i>
                                                                        <span>Subir</span>
                                                                    </button>
                                                                @endif

                                                                {{-- Botón ver archivo --}}
                                                                @if ($estadoDoc !=1)
                                                                    <a href="{{ route('show.document', ['identificador' => $idAsam, 'tipo' => 1]) }}"
                                                                        target="_blank"
                                                                        class="btn btn-dark rounded-pill d-flex align-items-center gap-2 px-3 py-2"
                                                                        title="Ver documento"
                                                                        style="color: white;">
                                                                        <i class="fas fa-eye"></i>
                                                                        <span>Ver</span>
                                                                    </a>
                                                                @endif



                                                                {{-- Estado --}}
                                                                @php
                                                                    $estado = match((int) ($estadoDoc ?? 1)) {
                                                                        4 => 'Rechazado',
                                                                        5 => 'Admitido',
                                                                        3 => 'Enviado',
                                                                        2 => 'Cargado',
                                                                        default => 'Pendiente',
                                                                    };
                                                                    $badgeClass = match($estado) {
                                                                        'Admitido' => 'success',
                                                                        'Enviado' => 'primary',
                                                                        'Rechazado' => 'danger',
                                                                        'Cargado' => 'info',
                                                                        default => 'warning',
                                                                    };
                                                                @endphp
                                                                <span class="badge bg-{{ $badgeClass }} fw-normal px-3 py-2">
                                                                    {{ $estado }}
                                                                </span>

                                                            </div>
                                                            @endif
                                                </div>

                                                <div class="actividad-body d-flex flex-column gap-3">
                                                    @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item)
                                                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center px-4 py-3 bg-light rounded-3 shadow-sm w-100">

                                                            {{-- Info del documento --}}
                                                            <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                                                                <span class="badge bg-primary fs-6 px-3 py-2">
                                                                    {{ $item->CODIGO }}
                                                                </span>
                                                                <span class="fw-semibold text-dark">
                                                                    {{ $item->NOMBRE_DOCUMENTO }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0 || $datosGenerales->ESTP_ID ==7)
                                        <div class="alert alert-warning">La documentación técnica se calculará al aprobar el proyecto</div>
                                        @else
                                            <div class="alert alert-warning">No hay documentos técnicos requeridos para este proyecto.</div>
                                        @endif
                                    @endforelse

                               </div>

                            @else
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0 || $datosGenerales->ESTP_ID ==7)
                                    <div class="alert alert-warning">La documentación técnica se calculará al aprobar el proyecto</div>
                                @else
                                    <div class="alert alert-warning">No hay documentos técnicos requeridos para este proyecto.</div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Pestaña: Requisitos legales y factibilidades -->
                    <div class="tab-pane fade" id="requisitos" role="tabpanel" aria-labelledby="requisitos-tab">
                        <div class="row">
                            <div class="col-12">
                                    @forelse ($requisitosLegalesFactibilidades as $tipoDocumento => $items)
                                    <div class="mb-5 p-3 bg-white rounded-4 shadow-sm">
                                        <div class="actividad">
                                            <div class="actividad-header border-bottom pb-2 mb-3">
                                                <strong class="fs-5" style="color: #030F4F">REQUISITO: {{ $tipoDocumento }}</strong>
                                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1 && $datosGenerales->ESTP_ID !=7)
                                                        {{-- Acciones --}}
                                                        <div  class="d-flex align-items-center gap-3 mt-3 mt-md-0">
                                                            @php
                                                              $idTipoDocCate = $items->first()->ID_TIPO_DOC_CATE ?? null;
                                                              $estadoDocumento = $items->first()->ID_ESTADO_DOC ?? null;
                                                              $comentario = $items->first()->COMENTARIOS_USUARIO ?? null;
                                                              $observacion = $items->first()->COMENTARIOS_REVISION ?? null;
                                                            @endphp

                                                                @if ($observacion != null)
                                                                    {{-- Botón ver comentario --}}
                                                                    <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalUltimaObservacion"
                                                                            data-identificador="{{$idAsam}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-observacion="{{$observacion}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Última observación</span>
                                                                    </button>
                                                                @endif

                                                             @if ($estadoDocumento == 4)
                                                                {{-- Botón ver comentario --}}
                                                                <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalVerComentario"
                                                                        data-identificador="{{$idTipoDocCate}}"
                                                                        data-tipo = "1"
                                                                        data-codigo="Documentación"
                                                                        data-comentario="{{$comentario}}">
                                                                        <i class="fas fa-comment-dots"></i>
                                                                    <span>Ver observación</span>
                                                                </button>
                                                            @endif


                                                            {{-- Botón subir --}}
                                                            @if ($estadoDocumento !=3 && $estadoDocumento !=5)
                                                                <button class="btn btn-success rounded-pill d-flex align-items-center gap-2 px-3 py-2 text-white" style="background-color: #030F4F"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalSubirDocumento"
                                                                    data-identificador="{{$idTipoDocCate}}"
                                                                    data-tipo = "2"
                                                                    data-codigo="Documentación"
                                                                    data-nombredoc="{{$tipoDocumento}}">
                                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Subir</span>
                                                                </button>
                                                            @endif


                                                            {{-- Botón ver archivo --}}
                                                            @if ($estadoDocumento !=1)
                                                                <a href="{{ route('show.document', ['identificador' => $idTipoDocCate , 'tipo' => 2]) }}"
                                                                    target="_blank"
                                                                    class="btn btn-dark rounded-pill d-flex align-items-center gap-2 px-3 py-2"
                                                                    title="Ver documento"
                                                                    style="color: white;">
                                                                    <i class="fas fa-eye"></i>
                                                                    <span>Ver</span>
                                                                </a>
                                                            @endif

                                                            {{-- Estado --}}
                                                            @php
                                                                $estado = match((int) ($estadoDocumento ?? 1)) {
                                                                    4 => 'Rechazado',
                                                                    5 => 'Admitido',
                                                                    3 => 'Enviado',
                                                                    2 => 'Cargado',
                                                                    default => 'Pendiente',
                                                                };
                                                                $badgeClass = match($estado) {
                                                                    'Admitido' => 'success',
                                                                    'Enviado' => 'primary',
                                                                    'Rechazado' => 'danger',
                                                                    'Cargado' => 'info',
                                                                    default => 'warning',
                                                                };
                                                            @endphp
                                                            <span class="badge bg-{{ $badgeClass }} fw-normal px-3 py-2">
                                                                {{ $estado }}
                                                            </span>
                                                        </div>
                                                        @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0 || $datosGenerales->ESTP_ID ==7)
                                       <div class="alert alert-warning">La documentación legal y factibilidades se calculará al aprobar el proyecto</div>
                                    @else
                                        <div class="alert alert-warning">Las factibilidades e información Legal no son requisitos para este proyecto.</div>
                                    @endif
                                @endforelse

                            </div>
                        </div>
                    </div>

                    <!-- Pestaña: Estudio de impacto ambiental -->
                    <div class="tab-pane fade" id="estudio" role="tabpanel" aria-labelledby="estudio-tab">
                        <div class="row">
                            <div class="col-12">
                                    @forelse ($estudioImpactoAmbiental as $estudio => $items)
                                    <div class="mb-5 p-3 bg-white rounded-4 shadow-sm">
                                        <div class="actividad">
                                            <div class="actividad-header border-bottom pb-2 mb-3">
                                                <strong class="fs-5" style="color: #030F4F">REQUISITO: {{ $estudio }}</strong>
                                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1 && $datosGenerales->ESTP_ID !=7)
                                                        {{-- Acciones --}}
                                                        <div  class="d-flex align-items-center gap-3 mt-3 mt-md-0">

                                                            @php
                                                              $idTipoDocCateImpacto = $items->first()->ID_TIPO_DOC_CATE ?? null;
                                                              $estadoImpacto = $items->first()->ID_ESTADO_DOC ?? null;
                                                              $comentario = $items->first()->COMENTARIOS_USUARIO ?? null;
                                                              $observacion = $items->first()->COMENTARIOS_REVISION ?? null;
                                                            @endphp

                                                                @if ($observacion != null)
                                                                    {{-- Botón ver comentario --}}
                                                                    <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalUltimaObservacion"
                                                                            data-identificador="{{$idAsam}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-observacion="{{$observacion}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Última observación</span>
                                                                    </button>
                                                                @endif

                                                            @if ($estadoDoc == 4)
                                                                {{-- Botón ver comentario --}}
                                                                <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalVerComentario"
                                                                        data-identificador="{{$idTipoDocCateImpacto}}"
                                                                        data-tipo = "3"
                                                                        data-codigo="Documentación"
                                                                        data-comentario="{{$comentario}}">
                                                                        <i class="fas fa-comment-dots"></i>
                                                                    <span>Ver Observación</span>
                                                                </button>
                                                            @endif

                                                            {{-- Botón subir --}}
                                                            @if ($estadoImpacto !=3 && $estadoImpacto !=5)
                                                                <button class="btn btn-success rounded-pill d-flex align-items-center gap-2 px-3 py-2 text-white" style="background-color: #030F4F"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalSubirDocumento"
                                                                        data-identificador="{{$idTipoDocCateImpacto}}"
                                                                        data-tipo = "3"
                                                                        data-codigo="Documentación"
                                                                        data-nombredoc="{{$estudio}}">
                                                                        <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Subir</span>
                                                                </button>
                                                            @endif


                                                            {{-- Botón ver archivo --}}
                                                            @if ($estadoImpacto !=1)
                                                                <a href="{{ route('show.document', ['identificador' => $idTipoDocCateImpacto , 'tipo' => 2]) }}"
                                                                    target="_blank"
                                                                    class="btn btn-dark rounded-pill d-flex align-items-center gap-2 px-3 py-2"
                                                                    title="Ver documento"
                                                                    style="color: white;">
                                                                    <i class="fas fa-eye"></i>
                                                                    <span>Ver</span>
                                                                </a>
                                                            @endif

                                                            {{-- Estado --}}
                                                            @php
                                                                $estado = match((int) ($estadoImpacto ?? 1)) {
                                                                    4 => 'Rechazado',
                                                                    5 => 'Admitido',
                                                                    3 => 'Enviado',
                                                                    2 => 'Cargado',
                                                                    default => 'Pendiente',
                                                                };
                                                                $badgeClass = match($estado) {
                                                                    'Admitido' => 'success',
                                                                    'Enviado' => 'primary',
                                                                    'Rechazado' => 'danger',
                                                                    'Cargado' => 'info',
                                                                    default => 'warning',
                                                                };
                                                            @endphp
                                                            <span class="badge bg-{{ $badgeClass }} fw-normal px-3 py-2">
                                                                {{ $estado }}
                                                            </span>
                                                        </div>
                                                        @endif
                                            </div>

                                        </div>
                                    </div>
                                @empty
                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0 || $datosGenerales->ESTP_ID ==7)
                                       <div class="alert alert-warning">El requisito de estudio de Impacto ambiental se calculará al aprobar el proyecto </div>
                                    @else
                                        <div class="alert alert-warning">El estudio de impacto ambiental no es requisito para este proyecto.</div>
                                    @endif
                                @endforelse

                            </div>
                        </div>
                    </div>

                    <!-- Pestaña : Calculadora de compensación ambiental -->
                    <div class="tab-pane fade" id="calculadora" role="tabpanel" aria-labelledby="calculadora-tab">
                        <div class="row">
                            <div class="col-12">
                                <div class="card shadow mt-3">
                                    <iframe src="https://usea.ambiente.gob.sv/calculadora/?cod={{$datosGenerales->COD_ANALISIS}}"  marginwidth="0" frameborder="0" scrolling="auto" marginheight="0" style="width: 100%; height:500px;align-items:left" name="I1" vspace="0" hspace="0"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Fin de las pestañas -->
            </div>
        </div>
    </div>

    </br>

    </br>
    <div class="container-fluid card">
        <div class="row align-items-center justify-content-between">
            <div class="col">
                <h4 style="color: #030F4F">Actividades seleccionadas</h4>
            </div>
            <div class="col-auto">
                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                    <button class="btn sidenav-dark text-white" style="border-radius: 20px;margin-top:5px"
                        onclick="LoadPage('{{route('index_ina')}}')">Editar
                    </button>
                @endif

            </div>
        </div>
        <hr>
        <div class="row">
            @foreach($subActividadesGuardadas as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100" style="background-color:#E8E9EA">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#030F4F">{{ $elemento->SUBACTIVIDAD }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>
    <div class="container-fluid card">
        <div class="row">
            <h4 style="color: #030F4F">Clases INA seleccionadas</h4>
            <hr>
            @foreach($actividadesInaSeleccionadas as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100" style="background-color:#030F4F">
                    <div class="card-body">
                        <h5 class="card-title" style="color:white">{{ $elemento->ACTIVIDAD }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>
    <div class="container-fluid card">
        <div class="row">
            <h4 style="color: #030F4F">Áreas ISA interceptadas por polígono</h4>
            <hr>
            @foreach($categoriasIsa as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100 position-relative" style="background-color: #E0E5F1">
                    <div class="card-body">
                        <!-- Porcentaje en la esquina superior derecha -->
                        <div style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background-color: #ff6347;
                                color: white;
                                padding: 5px 12px;
                                border-radius: 50px;
                                font-size: 0.85rem;
                                font-weight: bold;
                                box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                            ">
                            Porcentaje: {{ $elemento['porcentaje'] }}%
                        </div>

                        <!-- Título de la categoría -->
                        <h3 class="card-title" style="color:#030F4F; margin-top: 40px">
                            {{ $elemento['categoria'] }}
                        </h3>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>

    <p hidden class="text-center" id="CoorProyecto">
        {{ $datosGenerales->PROY_UBICACION}}
    </p>


    <!-- Modal Subir Documento -->
    <div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-labelledby="modalSubirDocumentoLabel" aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form id="formSubirDocumento" method="POST" action="{{ route('documento.subir') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
                @csrf
                <div class="modal-header bg-white border-bottom rounded-top-4 py-3 px-4">
                    <div class="w-100">
                        <h5 class="text-primary fw-bold mb-1" id="modalSubirDocumentoLabel">
                            <span id="codigoDocumento" class="badge bg-primary fs-6 px-3 py-2">CODIGO</span> &rarr; <span id="nombreDocumento">NOMBRE_DOCUMENTO</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body bg-light rounded-bottom-4 px-4 py-4">
                    <input class="d-none" name="tipo" id="tipo">
                    <input class="d-none" name="identificador" id="identificador">

                    <div class="mb-3">
                        <label for="archivo" class="form-label fw-semibold" style="color: #030F4F">Seleccionar archivo (PDF,.ZIP,)</label>
                        <input type="file" class="form-control border-1 shadow-sm" name="archivo" accept="application/pdf" required>
                    </div>

                    <div class="mb-3">
                        <label for="comentario" class="form-label fw-semibold" style="color: #030F4F">Comentarios :</label>
                        <textarea type="text" class="form-control border-1 shadow-sm" name="comentario" id="comentario" cols="30" rows="6"></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4 justify-content-end px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Subir</button>
                </div>
            </form>
        </div>
    </div>


    <div class="modal fade" id="modalVerComentario" tabindex="-1" aria-labelledby="modalVerComentarioLabel" aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-white border-bottom rounded-top-4 py-3 px-4">
                    <div class="w-100">
                        <h5 class="text-primary fw-bold mb-1" id="modalVerComentarioLabel">
                            <span id="nombreDocumentoVer">Comentario del documento</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body bg-light rounded-bottom-4 px-4 py-4">
                    <label class="form-label fw-semibold" style="color: #030F4F">Comentarios del usuario:</label>
                    <div class="border rounded-3 p-3 bg-white shadow-sm" style="min-height: 150px;">
                        <p id="comentarioUsuario" class="mb-0 text-dark" style="white-space: pre-line;"></p>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4 justify-content-end px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 20px">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUltimaObservacion" tabindex="-1" aria-labelledby="modalUltimaObservacionLabel" aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-white border-bottom rounded-top-4 py-3 px-4">
                    <div class="w-100">
                        <h5 class="text-primary fw-bold mb-1" id="modalUltimaObservacionLabel">
                            <span id="nombreDocumentoVer">Comentario del documento</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body bg-light rounded-bottom-4 px-4 py-4">
                    <label class="form-label fw-semibold" style="color: #030F4F">Observaciones:</label>
                    <div class="border rounded-3 p-3 bg-white shadow-sm" style="min-height: 150px;">
                        <p id="observacion" class="mb-0 text-dark" style="white-space: pre-line;"></p>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4 justify-content-end px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 20px">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL DE HISTORIAL DE RECHAZOS -->
<div class="modal fade" id="modalHistorialRechazos" tabindex="-1" role="dialog" aria-labelledby="modalHistorialLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            
            <!-- Encabezado del Modal -->
            <div class="modal-header bg-primary text-white" style="background-color: #030F4F !important; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                <h5 class="modal-title font-weight-bold" id="modalHistorialLabel">
                    <i class="fas fa-clipboard-list mr-2"></i> Historial Técnico de Devoluciones
                </h5>
                <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Cuerpo del Modal (Aquí va el Acordeón) -->
            <div class="modal-body bg-light">
                @if(isset($historialObservaciones) && count($historialObservaciones) > 0)
                    <div class="accordion" id="accordionModal">
                        @foreach($historialObservaciones as $index => $obs)
                            @php
                                $usuarioLimpio = str_replace('@%', '', $obs->usuario ?? 'Sistema');
                                $fechaFormato = \Carbon\Carbon::parse($obs->fecha_ejecucion)->format('d/m/Y h:i A');
                                $numeroRechazo = count($historialObservaciones) - $index;
                            @endphp

                            <div class="card border-0 mb-2 shadow-sm" style="border-radius: 8px;">
                                <!-- Encabezado de la Tarjeta -->
                                <div class="card-header bg-white p-0" id="headingModal{{ $index }}">
                                    <h2 class="mb-0">
                                        <button class="btn btn-block text-left p-3 text-decoration-none shadow-none" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapseModal{{ $index }}" 
                                                aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                                                aria-controls="collapseModal{{ $index }}">
                                            
                                            <div class="d-flex justify-content-between align-items-center w-100">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-danger text-white mr-3" style="font-size: 0.85em;">Rechazo #{{ $numeroRechazo }}</span>
                                                    <span class="text-dark font-weight-bold small">
                                                        <i class="far fa-calendar-alt text-muted"></i> {{ $fechaFormato }}
                                                    </span>
                                                </div>
                                                <i class="fas fa-chevron-down text-muted"></i>
                                            </div>
                                        </button>
                                    </h2>
                                </div>

                                <!-- Contenido de la Observación -->
                                <div id="collapseModal{{ $index }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="headingModal{{ $index }}" data-parent="#accordionModal">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <small class="text-muted font-weight-bold">OBSERVACIÓN TÉCNICA:</small>
                                            <small class="text-primary"><i class="fas fa-user"></i> {{ $usuarioLimpio }}</small>
                                        </div>
                                        <div class="p-3 rounded" style="background-color: #f8f9fa; border-left: 4px solid #dc3545;">
                                            <p class="mb-0 text-dark small" style="white-space: pre-line;">{{ $obs->detalle_adicional ?? 'Sin detalle registrado.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No hay detalles históricos registrados.</p>
                    </div>
                @endif
            </div>

            <!-- Pie del Modal -->
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


    <style>
    .documento-row {
            display: flex;
            align-items: center;
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 10px;
            border-radius: 0.5rem;
        }

    .reporte-container {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .actividad {
            border: 1px solid #ccc;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 6px;
        }

        .actividad-header {
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 6px 10px;
            border-bottom: 1px solid #ccc;
            display: flex;
            justify-content: space-between;
        }

        .actividad-body {
            padding: 6px 10px;
        }

        .indice-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #ddd;
            padding: 4px 0;
        }

        .indice-row-marcar {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #ddd;
            padding: 4px 0;
            color: #030F4F;
        }

        .badge-info {
            background-color: #e6f0fa;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .badge-success {
            background-color: #d4edda;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .texto-italic {
            font-style: italic;
            color: #666;
        }


        .configurar {
            width: auto;
            height: auto;
        }

        .d-flex {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .card-container {
            width: 200px;
            margin: 5px;
        }

        .card {
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .card-2 {
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .plus-sign {
            font-size: 2rem;
            font-weight: bold;
            margin: 5px 10px;
            line-height: 2.5rem;
        }

        .card-title {
            font-size: 1rem;
            text-align: center;
        }

        .card-text {
            text-align: center;
            font-weight: bold;
        }

        .index-value {
            font-size: 2.5rem;
        }

        .container {
            padding: 10px;
        }

        button {
            font-size: 0.875rem;
        }
    </style>

</div>


@endsection
