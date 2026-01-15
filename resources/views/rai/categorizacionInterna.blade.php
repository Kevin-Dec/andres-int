@extends('layouts.template')
@section('pretittle')
<div class="col-sm-12 col-md-2">
    <a href="{{route('proyectos.detalle', [$datosGenerales->PROY_ID])}}" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
</div>
@endsection
@section("scripts")
        <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
        <script>
  function redirigirMapa() {
    // ------------------------------------------
    // 1. PREPARAR DATOS
    // ------------------------------------------
    
    // A) Para el Reporte: COD_ANALISIS
    const codigoAnalisis = "{{ $datosGenerales->COD_ANALISIS ?? '' }}";

    // B) Para el Mapa: Coordenadas crudas
    const coorTextoElement = document.getElementById('CoorProyecto');
    const coorTexto = coorTextoElement ? coorTextoElement.innerText.trim() : '';

    if (!codigoAnalisis) { alert('Falta el Código de Análisis.'); return; }
    if (!coorTexto) { alert('Faltan las coordenadas.'); return; }

    // ------------------------------------------
    // 2. PROCESAR COORDENADAS (Lat,Long -> Long,Lat)
    // ------------------------------------------
    const coordenadas = coorTexto.replaceAll('(', '').replaceAll(')', '').split(',').map(c => c.trim());
    
    if (coordenadas.length % 2 !== 0) { alert('Error en formato de coordenadas.'); return; }

    const pares = [];
    for (let i = 0; i < coordenadas.length; i += 2) {
      pares.push(`${coordenadas[i+1]},${coordenadas[i]}`); // Invertir orden
    }
    const wherestr = pares.join(',');

    // ------------------------------------------
    // 3. URLs
    // ------------------------------------------
    //const urlReporte = `https://simacc.ambiente.gob.sv/reporte-analisis?codigo=${codigoAnalisis}`;
    const urlMapa = `https://simacc.ambiente.gob.sv/map?wherestr=${wherestr}&gtype=polygon`;

    // ------------------------------------------
    // 4. EJECUTAR APERTURA
    // ------------------------------------------
    
    
    // Abrimos el Mapa inmediatamente
    var win2 = window.open(urlMapa, '_blank');
    // Abrimos el Reporte
    //var win1 = window.open(urlReporte, '_blank');
    
    // 5. DETECTAR BLOQUEO
    //if (!win1 || !win2 || win1.closed || win2.closed) {
        //alert("⚠️ ATENCIÓN: El navegador bloqueó una de las ventanas.\n\nPor favor, busque el ícono de 'Ventana bloqueada' en la barra de direcciones (arriba a la derecha) y seleccione 'Permitir siempre'.");
    //}
  }
</script>


        <script>
            $(document).ready(function () {
            $('#formSubirDocumento').on('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {

                        $('#formSubirDocumento button[type="submit"]').prop('disabled', true).text('Subiendo...');
                    },
                    success: function (response) {

                        $('#modalSubirDocumento').modal('hide');

                        $('#content').html(response);
                        $('body').css('overflow', 'auto');
                        Swal.fire({
                                title: 'Guardado',
                                text: '¡Documento guardado con éxito!',
                                icon: 'success'
                        });

                    },
                    error: function (xhr) {
                        console.error(xhr);
                        alert('Ocurrió un error al subir el archivo.');
                    },
                    complete: function () {
                        $('#formSubirDocumento button[type="submit"]').prop('disabled', false).text('Subir');
                    }
                });
            });

            const modal = document.getElementById('modalSubirDocumento');
            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                const docCatId = button.getAttribute('data-identificador') || '';
                const tipo = button.getAttribute('data-tipo') || '';
                const tipoDocumento = button.getAttribute('data-codigo') || '';
                const nombreDocumento = button.getAttribute('data-nombredoc') || '';

                // Llenamos campos del modal.
                document.getElementById('identificador').value = docCatId;
                document.getElementById('tipo').value = tipo;
                document.getElementById('codigoDocumento').textContent = tipoDocumento;
                document.getElementById('nombreDocumento').textContent = nombreDocumento;

            });
           });
        </script>

        <script>
            $(document).ready(function () {
            $('#formObservarDocumento').on('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {

                        $('#formObservarDocumento button[type="submit"]').prop('disabled', true).text('Guardando...');
                    },
                    success: function (response) {

                        $('#modalObservarDocumento').modal('hide');


                        //$('body').css('overflow', 'auto');
                        location.reload();


                        Swal.fire({
                                title: 'Guardado',
                                text: '¡Documento guardado con éxito!',
                                icon: 'success'
                        });

                    },
                    error: function (xhr) {
                        console.error(xhr);
                        alert('Ocurrió un error al subir el archivo.');
                    },
                    complete: function () {
                        $('#formObservarDocumento button[type="submit"]').prop('disabled', false).text('Guardar');
                    }
                });
            });

            const modal = document.getElementById('modalObservarDocumento');
            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                const docCatId = button.getAttribute('data-identificador') || '';
                const tipo = button.getAttribute('data-tipo') || '';
                const tipoDocumento = button.getAttribute('data-codigo') || '';
                const nombreDocumento = button.getAttribute('data-nombredoc') || '';

                // Llenamos campos del modal
                document.getElementById('identificadorDoc').value = docCatId;
                document.getElementById('tipoDoc').value = tipo;
                document.getElementById('codigoDocumentoObservar').textContent = tipoDocumento;
                document.getElementById('nombreDocumentoObservar').textContent = nombreDocumento;

            });
        });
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

        <script>
            const redireccion = '{{ route('ventanilla_verificacion.index') }}';

            function confirmarPresentacion(url) {
                Swal.fire({
                    title: '¿Está seguro?',
                    text: 'Al presentar la documentación, el estado de todos los documentos pasará a "Enviado" y el estado del proyecto cambiará al estado general "Documentos en verificación" , no podrás editar la documentación mientras el proceso esté en verificación.',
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
                            $('#bodyContent').html(response);
                            $('body').css('overflow', 'auto');

                            },
                            error: function () {
                                Swal.fire('Error', 'Ocurrió un problema al procesar la solicitud.', 'error');
                            }
                        });
                    }
                });
            }


            function Aprobar(url) {
                Swal.fire({
                    title: '¿Está seguro?',
                    text: 'Al aprobar la documentación, el proyecto pasará al proceso de evaluación ambiental y se le enviará un correo de confirmación al titular',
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
                            //$('#bodyContent').html(response);
                            //$('body').css('overflow', 'auto');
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


            function Rechazar(url) {
                Swal.fire({
                    title: '¿Está seguro?',
                    text: 'Al rechazar la documentación, se le enviará un correo al usuario con las observaciones y se le habilitará el espacio de documentos rechazados para volver a cargarlos.',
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
                            //$('#bodyContent').html(response);
                            //$('body').css('overflow', 'auto');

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
        </script>

        <script>
    function abrirModalDescargas(idProyecto) {
        // 1. Mostrar el modal
        var myModal = new bootstrap.Modal(document.getElementById('modalDescargas'));
        myModal.show();

        // 2. Limpiar contenido previo y mostrar spinner
        $('#modalDescargasBody').html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2">Buscando documentos aprobados...</p>
            </div>
        `);

        // 3. Petición AJAX
        $.ajax({
            url: '/administrar/ventanilla/documentos-aprobados/' + idProyecto, // Asegúrate que coincida con tu ruta
            type: 'GET',
            success: function(response) {
                $('#modalDescargasBody').html(response);
            },
            error: function(xhr) {
                $('#modalDescargasBody').html(`
                    <div class="alert alert-danger">
                        Ocurrió un error al cargar los documentos. Intente nuevamente.
                    </div>
                `);
            }
        });
    }
</script>


@endsection

@section('content')

<div  class="card shadow" style="min-height: 150px;">
    <div class="col-12 row p-3">
        <h2><b>Descripción del proyecto</b></h2>
    </div>
    <div class="row m-3 mt-0 mb-2">
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Nombre proyecto</b></div>
            <div class="col-12 small">{{$datosGenerales->PROY_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Monto</b></div>
            <div class="col-12 small">$ {{$datosGenerales->PROY_MONTO}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Departamento</b></div>
            <div class="col-12 small">{{$departamento->DEPA_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Municipio</b></div>
            <div class="col-12 small">{{$municipio->MUNI_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Dirección</b></div>
            <div class="col-12 small">{{$datosGenerales->PROY_DIRECCION}}</div>
        </div>
        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Descripción</b></div>
            <div class="col-12 small">{{$datosGenerales->PROY_DESCRIPCION}}</div>
        </div>
        
        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
    <div class="col-12 small"><b>Ubicación Geoespacial (Vértices)</b></div>
    <div class="col-12 small">
        @php
            // 1. Limpieza y preparación de datos
            $cadenaLimpia = str_replace(['(', ')', ' '], '', $datosGenerales->PROY_UBICACION);
            $arrayDatos = explode(',', $cadenaLimpia);
            
            // Calcular cuántos pares de coordenadas existen
            $totalComponentes = count($arrayDatos);
            $totalVertices = floor($totalComponentes / 2); 
            
            // Límite para mostrar lista completa (Ej: 10 para vista web para no ocupar mucho espacio)
            $limiteVisualizacion = 10; 
            $esListaCompleta = ($totalVertices <= $limiteVisualizacion);
        @endphp

        {{-- Tabla compacta para la vista web --}}
        <div class="table-responsive" style="max-height: 200px; overflow-y: auto; border: 1px solid #eee;">
            <table class="table table-sm table-striped mb-0" style="font-size: 0.8rem;">
                <thead class="table-light" style="position: sticky; top: 0;">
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
    <iframe src="https://proximity.ambiente.gob.sv/html/mapproximity.php?id={{$datosGenerales->PROY_ID}}"  marginwidth="0" frameborder="0" scrolling="auto" marginheight="0" style="width: 100%; height: 700px" name="I1" vspace="0" hspace="0"></iframe>
</div>



<div class="card shadow mt-3">
    <div class="col-12 row m-3 mb-1">
        <div class="col-xl-3 col-md-6 col-sm-12 mb-3 ">
            <div class="col-12 small"><b>Archivo kml</b></div>
            <a class="btn colorSea text-white" target="_blank" href="{{route('generar-kml')}}">Bajar kml</a>
        </div>

        @if(in_array(10, Session::get('privilegios')))
            <div class="col-xl-3 col-md-6 col-sm-12 mb-3">
                <div class="col-12 small"><b>Botón de acción</b></div>
                <button class="btn colorSea text-white"
                onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$datosGenerales->PROY_ID, 1])}}', '#modal-content', true, '#modal-used')">
                Aceptar o anular tramites</button>
            </div>
        @endif

        <div class="col-xl-3 col-md-6 col-sm-12 mb-3" style="display:none" >
            <div class="col-12 small"><b>Abrir VIGEA</b></div>
            <a class="btn colorSea text-white" target="_blank" href="http://mapas.marn.gob.sv/VIGEA/nepamap.aspx?wherestr={{$Coordenadas}}&searchtype=geom&gtype=polygon&srs=4326">VIGEA</a>
        </div>
    </div>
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

                <div class="font-weight-bold justify-content-end">

                    @if( $datosGenerales->ESTP_ID == 3)

                        <button  class="btn btn-success text-white rounded-3" style="border-radius: 20px;"
                            onclick="Aprobar('{{ route('notificar.aprobacion-documentacion') }}')">Aprobar
                        </button>&nbsp;

                        <button class="btn btn-danger text-white rounded-3" style="border-radius: 20px;"
                            onclick="Rechazar('{{ route('notificar.observaciones-documentacion') }}')">Rechazar
                        </button>

                    @endif



                    {{-- NUEVO BOTÓN DE DESCARGA --}}
        {{-- Solo se muestra si el estado del proyecto sugiere que ya hay docs aprobados, 
             o puedes dejarlo siempre visible y que el modal diga "No hay docs" --}}
        {{-- NUEVO BOTÓN DE DESCARGA --}}
<button type="button" 
        class="btn btn-success text-white rounded-3 mb-2" 
        style="border-radius: 20px;"
        onclick="abrirModalDescargas({{ $datosGenerales->PROY_ID }})">
    <i class="fas fa-cloud-download-alt"></i> Descargar Documentos
</button>

                    <a href="{{ route('reporte.pdf')}}" class="btn text-white heartBeat"  target="_blank" style="padding-bottom: 10px;border-radius:20px;background-color: #030F4F">
                        <i class="fas fa-file-pdf"></i> Descargar Reporte
                    </a>
                    <!-- Botón para generar Google Doc (NUEVO) -->
                    <a href="{{ route('reporte.google-doc') }}" class="btn text-white" target="_blank" style="padding-bottom: 10px; border-radius: 20px; background-color: #4285F4;" title="Generar un documento editable en Google Docs">
                            <i class="fab fa-google-drive"></i>&nbsp;
                            Generar Google Doc
                    </a>
                    
                    @if($seguimientoCategorizacion->PRESENTAR_INFORMACION == 1 && $datosGenerales->ESTP_ID == 2)
                        <button hidden class="btn btn-success text-white rounded-3 heartBeat" style="border-radius: 20px;"
                            onclick="confirmarPresentacion('{{ route('presentar.info') }}')">Presentar<br>información
                        </button>
                    @endif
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
                                    <button hidden class="btn sidenav-dark text-white" style="border-radius: 20px"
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
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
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
                            <p class="card-text" >Categoría</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                    <button hidden class="btn btn-success text-white rounded-3" style="border-radius: 20px"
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
                    <li class="nav-item d-none" role="presentation">
                        <button class="nav-link" id="detalle-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#detalle" type="button" role="tab" aria-controls="detalle"
                            aria-selected="true"><strong>Información general <br> del proyecto</strong>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="reporte-tab" style="color: #030F4F" data-bs-toggle="tab" data-bs-target="#reporte"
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
                    <div class="tab-pane fade show" id="detalle" role="tabpanel"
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
                                                    <span class="fw-bold fs-5">Municipio:</span>&nbsp;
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

                            <div class="col-lg-6 card-body p-0" id="map"
                                style="height: 400px; border-radius: 8px;"></div>
                        </div>
                    </div>
                    <!-- Pestaña: Reporte -->
                    <!-- Pestaña: Reporte -->
                    <div class="tab-pane fade show active" id="reporte" role="tabpanel" aria-labelledby="reporte-tab">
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
                            <div class="col-12">
                                    @forelse ($documentosTecnicos as $aspecto => $items)
                                    <div class="mb-5 p-3 bg-white rounded-4 shadow-sm">
                                        <div class="actividad">
                                            <div class="actividad-header border-bottom pb-2 mb-3">
                                                <div class="d-flex flex-column">
                                                    <strong class="fs-5" style="color: #030F4F;font-size:18px">
                                                        ASPECTO: {{ $aspecto }}
                                                    </strong>
                                                    <span class="badge fw-normal px-3 py-2" style="background-color: #030F4F;border-radius: 20px;font-size:12px">
                                                        {{-- Usa '??' para mostrar 'Pendiente' si la variable no existe o es nula --}}
Fecha de carga del documento: {{ $items->first()->FECHA_CARGA ?? 'Pendiente' }}
                                                    </span>
                                                </div>
                                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1)
                                                        {{-- Acciones --}}
                                                        <div  class="d-flex align-items-center gap-3 mt-3 mt-md-0">
                                                            @php
                                                              $idAsam = $items->first()->ID_ASAM ?? null;
                                                              $estadoDoc = $items->first()->ID_ESTADO_DOC ?? null;
                                                              $comentario = $items->first()->COMENTARIOS_USUARIO ?? null;
                                                              $observacion = $items->first()->COMENTARIOS_REVISION ?? null;
                                                            @endphp

                                                            @if ($observacion != null)
                                                                    {{-- Botón ver última observacion --}}
                                                                    <button  class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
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

                                                            {{-- Botón ver comentario --}}
                                                            <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalVerComentario"
                                                                        data-identificador="{{$idAsam}}"
                                                                        data-tipo = "1"
                                                                        data-codigo="Documentación"
                                                                        data-comentario="{{$comentario}}">
                                                                        <i class="fas fa-comment-dots"></i>
                                                                    <span>Ver comentarios usuario</span>
                                                            </button>

                                                            @if($estadoDoc !==3 && $estadoDoc !==5)
                                                                <button  class="btn btn-info d-none d-flex align-items-center gap-2 px-3 py-2 text-white" style="background-color: #030F4F; border-radius:20px"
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
                                                                    class="btn btn-dark  d-flex align-items-center gap-2 px-3 py-2"
                                                                    title="Ver documento"
                                                                    style="color: white;border-radius:20px">
                                                                    <i class="fas fa-eye"></i>
                                                                    <span>Ver documento</span>
                                                                </a>
                                                            @endif

                                                            @if ($estadoDoc == 3)
                                                                <button  class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalObservarDocumento"
                                                                        data-identificador="{{$idAsam}}"
                                                                        data-tipo = "1"
                                                                        data-codigo="Documentación"
                                                                        data-nombredoc="{{$aspecto}}">
                                                                        <i class="fas fa-pencil-alt"></i>
                                                                    <span>Observar</span>
                                                                </button>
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
                                                            <!-- <span class="badge bg-{{ $badgeClass }} fw-normal px-3 py-2">
                                                                {{ $estado }}
                                                            </span> -->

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
                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                       <div class="alert alert-warning">La documentación técnica se calculará al asignar la titularidad al proyecto</div>
                                    @else
                                        <div class="alert alert-warning">No hay documentos técnicos requeridos para este proyecto.</div>
                                    @endif
                                @endforelse

                            </div>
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
                                                <div class="d-flex flex-column">
                                                    <strong class="fs-5" style="color: #030F4F;font-size:18px">
                                                        <strong class="fs-5" style="color: #030F4F">REQUISITO: {{ $tipoDocumento }}</strong>
                                                    </strong>
                                                    <span class="badge fw-normal px-3 py-2" style="background-color: #030F4F;border-radius: 20px;font-size:12px">
                                                        Fecha de carga del documento: {{ $items->first()->FECHA_CARGA }}
                                                    </span>
                                                </div>

                                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1)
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
                                                                    <button  class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalUltimaObservacion"
                                                                            data-identificador="{{$idTipoDocCate}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-observacion="{{$observacion}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Última observación</span>
                                                                    </button>
                                                            @endif

                                                            {{-- Botón subir --}}
                                                            @if ($estadoDocumento !=3 && $estadoDocumento !=5)
                                                                <button class="btn btn-success d-none d-flex align-items-center gap-2 px-3 py-2 text-white" style="background-color: #030F4F;border-radius:20px"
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

                                                            {{-- Botón ver comentario --}}
                                                            <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalVerComentario"
                                                                        data-identificador="{{$idTipoDocCate}}"
                                                                        data-tipo = "1"
                                                                        data-codigo="Documentación"
                                                                        data-comentario="{{$comentario}}">
                                                                        <i class="fas fa-comment-dots"></i>
                                                                    <span>Ver comentarios usuario</span>
                                                            </button>

                                                            {{-- Botón ver archivo --}}
                                                            @if ($estadoDocumento !=1)
                                                                <a href="{{ route('show.document', ['identificador' => $idTipoDocCate , 'tipo' => 2]) }}"
                                                                    target="_blank"
                                                                    class="btn btn-dark  d-flex align-items-center gap-2 px-3 py-2"
                                                                    title="Ver documento"
                                                                    style="color: white; border-radius:20px">
                                                                    <i class="fas fa-eye"></i>
                                                                    <span>Ver documento</span>
                                                                </a>
                                                            @endif

                                                            @if ($estadoDocumento ==3)
                                                                <button class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalObservarDocumento"
                                                                    data-identificador="{{$idTipoDocCate}}"
                                                                    data-tipo = "2"
                                                                    data-codigo="Documentación"
                                                                    data-nombredoc="{{$tipoDocumento}}">
                                                                    <i class="fas fa-pencil-alt"></i>
                                                                    <span>Observar</span>
                                                                </button>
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
                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                       <div class="alert alert-warning">La documentación legal se calculará al asignar la titularidad al proyecto</div>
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
                                                <div class="d-flex flex-column">
                                                    <strong class="fs-5" style="color: #030F4F;font-size:18px">
                                                        <strong class="fs-5" style="color: #030F4F">REQUISITO: {{ $estudio }}</strong>
                                                    </strong>
                                                    <span class="badge fw-normal px-3 py-2" style="background-color: #030F4F;border-radius: 20px;font-size:12px">
                                                        Fecha de carga del documento: {{ $items->first()->FECHA_CARGA }}
                                                    </span>
                                                </div>

                                                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 1)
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
                                                                    <button  class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#modalUltimaObservacion"
                                                                            data-identificador="{{$idTipoDocCateImpacto}}"
                                                                            data-tipo = "1"
                                                                            data-codigo="Documentación"
                                                                            data-observacion="{{$observacion}}">
                                                                            <i class="fas fa-comment-dots"></i>
                                                                        <span>Última observación</span>
                                                                    </button>
                                                            @endif
                                                            {{-- Botón subir --}}
                                                            @if ($estadoImpacto !=3 && $estadoImpacto !=5)
                                                                <button  class="btn btn-success d-flex align-items-center gap-2 px-3 py-2 text-white d-none" style="background-color: #030F4F;border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalSubirDocumento"
                                                                        data-identificador="{{$idTipoDocCateImpacto}}"
                                                                        data-tipo = "3"
                                                                        data-codigo="Documentación"
                                                                        data-nombredoc="{{$tipoDocumento}}">
                                                                        <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Subir</span>
                                                                </button>
                                                            @endif

                                                            {{-- Botón ver comentario --}}
                                                            <button  class="btn btn-info d-flex align-items-center gap-2 px-3 py-2 text-white" style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalVerComentario"
                                                                        data-identificador="{{$idTipoDocCateImpacto}}"
                                                                        data-tipo = "1"
                                                                        data-codigo="Documentación"
                                                                        data-comentario="{{$comentario}}">
                                                                        <i class="fas fa-comment-dots"></i>
                                                                    <span>Ver comentarios usuario</span>
                                                            </button>

                                                            {{-- Botón ver archivo --}}
                                                            @if ($estadoImpacto !=1)
                                                                <a href="{{ route('show.document', ['identificador' => $idTipoDocCateImpacto , 'tipo' => 2]) }}"
                                                                    target="_blank"
                                                                    class="btn btn-dark d-flex align-items-center gap-2 px-3 py-2"
                                                                    title="Ver documento"
                                                                    style="color: white;border-radius:20px">
                                                                    <i class="fas fa-eye"></i>
                                                                    <span>Ver Documento</span>
                                                                </a>
                                                            @endif

                                                            @if($estadoImpacto ==3)
                                                                <button  class="btn btn-warning d-flex align-items-center gap-2 px-3 py-2 text-white " style="border-radius:20px"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#modalObservarDocumento"
                                                                        data-identificador="{{$idTipoDocCateImpacto}}"
                                                                        data-tipo = "3"
                                                                        data-codigo="Documentación"
                                                                        data-nombredoc="{{$estudio}}">
                                                                        <i class="fas fa-pencil-alt"></i>
                                                                    <span>Observar</span>
                                                                </button>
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
                                    @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                                       <div class="alert alert-warning">El requisito de estudio de Impacto ambiental se calculará al agregar la titularidad al proyecto </div>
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
            <div class="col-auto d-none">
                @if ($seguimientoCategorizacion->ASIGNACION_TITULAR == 0)
                    <button hidden class="btn sidenav-dark text-white" style="border-radius: 20px;margin-top:5px"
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

    <div class="modal fade" id="modalObservarDocumento" tabindex="-1" aria-labelledby="modalObservarDocumentoLabel" aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form id="formObservarDocumento" method="POST" action="{{ route('documento.observar') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
                @csrf
                <div class="modal-header bg-white border-bottom rounded-top-4 py-3 px-4">
                    <div class="w-100">
                        <h5 class="text-primary fw-bold mb-1" id="modalObservarDocumentoLabel">
                            <span id="codigoDocumentoObservar" class="badge bg-primary fs-6 px-3 py-2">CODIGO</span> &rarr; <span id="nombreDocumentoObservar">NOMBRE_DOCUMENTO</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body bg-light rounded-bottom-4 px-4 py-4">
                    <input class="d-none" name="tipoDoc" id="tipoDoc">
                    <input class="d-none" name="identificadorDoc" id="identificadorDoc">

                    <div class="mb-3">
                        <label for="observaciones" class="form-label fw-semibold" style="color: #030F4F">Observaciones :</label>
                        <textarea type="text" class="form-control border-1 shadow-sm" name="observaciones" id="observaciones" cols="30" rows="6" required></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4 justify-content-end px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary  px-4" data-bs-dismiss="modal" style="border-radius: 20px">Cancelar</button>
                    <button type="submit" class="btn btn-primary  px-4" style="border-radius:20px">Guardar</button>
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
                            <span id="nombreDocumentoVer">Comentarios del documento</span>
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
                            <span id="nombreDocumentoVer">Observaciones del documento</span>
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


    <!-- Modal para Descargas -->
<div class="modal modal-blur fade" id="modalDescargas" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Documentos recepcionados para descarga</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalDescargasBody">
        <!-- Aquí se cargará el contenido AJAX -->
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Cargando documentos...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
          Cerrar
        </button>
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
@endsection
