
@foreach($lstResoluciones as $key => $item)
<div class="card shadow mb-3">
    <p style="display: none" id="evaluacionCargada">{{ $item->EVAL_ID }}</p>
    <div class="card-body">
        <div class="row">
        {{-- ALERT Y BOTONES --}}
            <div class="col-12 px-2 py-2">
                <div class="d-flex bd-highlight">
                    <div class="p-2 flex-grow-1 bd-highlight">

                        <div class="alert alert-primary" role="alert">
                            <i class="fas fa-info-circle text-info"></i> Estado de la resolución <strong>  {{ $item->ESTD_NOMBRE }}</strong>
                                @if(isset($item->EVAL_FECHAESTADODOCUMENTO))
                                <strong> {{ \Carbon\Carbon::parse($item->SOLF_FCREACION)->format('d/m/Y h:i a') }}</strong>
                                @endif
                        </div>

                        @if ($item->FIRMA_ELECTRONICA == 1)
                            <div class="alert alert-info" role="alert">
                                <strong>Documento firmado digitalmente(FEC)</strong><img src="https://documentos-varios.s3.amazonaws.com/sea/firmaDigital.png" width="40" height="40">
                            </div>
                        @endif

                    </div>
                    <div class="p-2 bd-highlight">
                        <div class="row p-2">
                                <div class="col-6 pl-1">
                                    @csrf
                                    <button onclick="MakeRequestData('{{ route('proyecto-detalle-tab-resolucion-modal-resolucion') }}', '#modal-content',
                                        true, '#modal-used', 'POST', 2, '', false, false, ['ACTI_ID/{{ $item->ACTI_ID }}','EVAL_ID/{{ $item->EVAL_ID }}',
                                        'CATE_ID/{{ $item->CATE_ID }}', 'action/cargar'])" class="btn mb-2 text-white" type="button" data-toggle='tooltip' title="Tomar número de resolución" style="background-color:#195999">
                                        Resolución &nbsp;
                                        <img src="{{ asset("images/ticket.svg") }}" alt="Ticket" height="21">
                                    </button>
                                </div>
                                <div class="col-6 pr-1">
                                    @if (in_array(22, Session::get('privilegios')) && !$item->EVAL_ELABORADO)
                                        <a onclick="
                                        MakeRequestData('{{route('modal-edit-resolucion')}}', '#modal-content', true, '#modal-used', 'POST',
                                                2, '', false, false, ['categoria/{{$item->CATE_ID}}', 'id/{{$item->PROY_ID}}', 'evaluacion/{{$item->EVAL_ID}}'])"
                                            class="btn btn-warning mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEditResolucion{{ $item->EVAL_ID }}">
                                            Editar &nbsp; <i class="fas fa-pencil-alt"></i>
                                        </a>
                                    @endif
                                </div>

                        </div>

                    </div>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-12 col-md-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                        @if(isset($item->EVAL_FECHACATEGORIZACION))
                                        {{ \Carbon\Carbon::parse($item->EVAL_FECHACATEGORIZACION)->format('d/m/Y h:i a') }}
                                        @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha categorización</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lbl" class="font-weight-bold my-0 py-0">{{ $item->CATE_NOMBRE }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Categoria evaluada</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lbl" class="font-weight-bold my-0 py-0"> {{ $item->ACTI_NOMBRE }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Última actividad</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                        @if(isset($item->EVAL_FECHAACTIVIDAD))
                                        {{ \Carbon\Carbon::parse($item->EVAL_FECHAACTIVIDAD)->format('d/m/Y h:i a') }}
                                        @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha última actividad</p>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-sm-12 col-md-4">
                        <div class="row">
                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lblNumeroResolucion{{ $item->EVAL_ID }}" class="font-weight-bold my-0 py-0">
                                        @if(isset($item->PROY_INICIALIDENTIFICADOR))
                                            {{ $item->PROY_INICIALIDENTIFICADOR }}
                                        @endif
                                        @if(isset($item->PROY_IDENTIFICADOR))
                                            {{ $item->PROY_IDENTIFICADOR }}
                                        @endif
                                        -R-
                                        @if(isset($item->EVAL_NUMEROAPROBACION))
                                            {{ $item->EVAL_NUMEROAPROBACION }}
                                        @endif
                                        -
                                        @if(isset($item->EVAL_ANIOAPROB))
                                            {{ $item->EVAL_ANIOAPROB }}
                                        @endif
                                         </h4>
                                         <h4 style="display: none" id="nombreQR{{$item->EVAL_ID}}">{{ $item->PROY_INICIALIDENTIFICADOR }}-{{ $item->PROY_IDENTIFICADOR }}-R-{{ $item->EVAL_NUMEROAPROBACION }}-{{ $item->EVAL_ANIOAPROB }}</h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Número resolución</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lblTIPR_RESPUESTA{{ $item->EVAL_ID }}" class="font-weight-bold my-0 py-0">
                                        @if(isset($item->TIPR_RESPUESTA))
                                            {{ $item->TIPR_RESPUESTA }}
                                        @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Respuesta</p>
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <a id="lblResolucionDescarga{{ $item->EVAL_ID }}" target="_blank" href="{{ VerDocumento($item->EVAL_RESPUESTAADJUNTO, $item->EVAL_MIGRADO, $item->EVAL_ID, 'RESOLUCION') }}" class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                                </div>
                            </div>

                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <a id="lblResolucionaActaNotificacion{{ $item->EVAL_ID }}" target="_blank" href="{{ VerDocumento($item->EVAL_RESPUESTAADJUNTO, $item->EVAL_MIGRADO, $item->EVAL_ID, 'RESOLUCION') }}" class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp; Acta de notificación </a>
                                </div>
                            </div>


                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lblEVAL_NOTA{{ $item->EVAL_ID }}" class="font-weight-bold my-0 py-0">
                                        @if(isset($item->TIPR_RESPUESTA))
                                            {{ $item->EVAL_NOTA }}
                                        @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Notas</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-12 col-md-4">

                         @if ($item->CATE_NOMBRE == "N1" || $item->CATE_NOMBRE =="MODF" || $item->CATE_NOMBRE =="RR" || $item->CATE_NOMBRE =="AUDIT" || $item->CATE_NOMBRE =="N2")

                                @if (isset($item->COD_CORRESPONDENCIA) || $item->EVAL_FECHACATEGORIZACION < '2024-01-18')
                                    Correspondencia:
                                    <p id="correspondencia{{$item->EVAL_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$item->COD_CORRESPONDENCIA}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$item->EVAL_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>
                                @else
                                    <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$item->EVAL_ID, 1])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                                @endif
                         @else

                         @endif


                         &nbsp;&nbsp;&nbsp;&nbsp;
                         @if (!empty($item->COD_CORRESPONDENCIA) || !is_null($item->COD_CORRESPONDENCIA)|| $item->CATE_NOMBRE != 'N1' || $item->EVAL_FECHACATEGORIZACION < '2024-01-18')
                            <div class="col-md-4">
                                <div class="col-sm-12">
                                    <div class="contenedorqr" id="contenedorqr{{$item->EVAL_ID}}"></div>
                                    <br>
                                    <button type="button" id="descargarQR{{$item->EVAL_ID}}"  onclick="descargarCodigoQR({{$item->EVAL_ID}})"  class="btn colorSea text-white">Descargar QR</button>
                                    <br>
                                    <br>
                                    <button hidden type="button" id="firmaElectronica"  onclick="openModal('{{ route('modal.pin',[$item->EVAL_ID]) }}','GET')"  class="btn btn-info">Firmar Documento</button>
                                </div>
                            </div>
                        @else
                            <h4 class="heartBeat">El código QR correspondiente al documento será generado al agregar la correspondencia</h4>
                        @endif


                    </div>
                    </div>
                </div>
            </div>
    </div>
</div>
@endforeach

<style>
    .contenedorqr {
        margin: 0;
        padding: 0;
        width:200px
    }
</style>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<script>

  function descargarCodigoQR(idEvaluacion) {

    const contenedor = "contenedorqr" + idEvaluacion;

    const contenedorQR = document.getElementById(contenedor);
    var contenedorArchivo = 'nombreQR' + idEvaluacion;

    var nombreArchivo = document.getElementById(contenedorArchivo);
    var nombre = nombreArchivo.textContent;

    console.log(nombre);


        html2canvas(contenedorQR).then(function(canvas) {

            const enlace = document.createElement('a');
            enlace.href = canvas.toDataURL('image/png').replace('image/png', 'image/octet-stream');
            enlace.download = nombre + '.png';


            enlace.click();
        });

  }


        $(document).ready(function () {

            const elementos = document.querySelectorAll('p#evaluacionCargada');
            const valores = [];

            elementos.forEach((elemento) => {
                valores.push(elemento.textContent);
            });

            for(i=0; i<valores.length; i++){

                generarQR(valores[i]);

            }

        });



        function generarQR(idEvaluacion) {
            var contenedor = "#contenedorqr" + idEvaluacion;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/documentos/firma/"  + idEvaluacion,
                render  : "canvas",
                background : "#ffffff",
                foreground : "#000000",
                width : 200,
                height: 200
            });

        }


        function firmarDocumento(id) {

            $.ajax({
                        url: '{{ route("firma.electronica") }}' + '/' + id,
                        method: 'GET',
                            success: function(response) {

                                window.open(response, "_blank");

                            },
                            error: function(error) {
                                console.log(error);
                            }
                });

        }


        function copiarAlPortapapeles(correspondencia) {
           var identificador = "correspondencia" + correspondencia;

            var contenido = document.getElementById(identificador);
            var seleccion = window.getSelection();
            var rango = document.createRange();
            rango.selectNodeContents(contenido);
            seleccion.removeAllRanges();
            seleccion.addRange(rango);

            document.execCommand("copy");

            seleccion.removeAllRanges();

            alert("¡Copiado al portapapeles!");
        }



</script>



