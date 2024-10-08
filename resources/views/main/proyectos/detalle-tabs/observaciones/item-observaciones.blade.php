@foreach ($observaciones as $key => $item)
    <div id="itemobservacion-{{ $item->OBSE_ID }}">
        <p style="display: none" id="observacionCargada">{{ $item->OBSE_ID }}</p>

        <div class="card shadow mb-3">
            <div class="card-body">
                <div class="row">

                    <div class="col-12 px-2 py-2">
                        <div class="alert alert-primary" role="alert">
                            <i class="fas fa-info-circle text-info"></i> Estado del documento
                            <strong>{{ $item->ESTD_NOMBRE }}
                                {{ \Carbon\Carbon::parse($item->OBSE_FESTADO)->format('d/m/Y h:i a') }}</strong>
                        </div>
                        @if ($item->FIRMA_ELECTRONICA == 1)
                            <div class="alert alert-info" role="alert">
                                <strong>Documento firmado digitalmente(FEC)</strong><img src="https://documentos-varios.s3.amazonaws.com/sea/firmaDigital.png" width="40" height="40">
                            </div>
                        @endif
                    </div>

                    <div class="col-12 mb-3 text-end">
                        <a target="_blank" href="{{ VerDocumento($item->OBSE_ADJUNTO, $item->OBSE_MIGRADO, $item->EVAL_ID, 'OBSERVACIONES') }}"
                            class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp;
                            Descargar </a>
                        @if (in_array(20, Session::get('privilegios')) && $item->OBSE_ELABORADO != 1)
                            <button class="btn btn-warning ms-2"
                                onclick="
                                MakeRequestData('{{ route('proyectos.detalle-tab-observaciones-modal') }}', '#modal-content', true, '#modal-used', 'POST',
                                    2, '', false, false, ['Id/{{ $item->OBSE_ID }}','Contenedor/#itemobservacion-{{ $item->OBSE_ID }}'])">
                                Editar &nbsp;<i class="fa fa-pencil-alt"></i></button>
                        @endif
                        @if(in_array(45,Session::get('privilegios')))
                            <button class="btn btn-primary ms-2"
                                onclick="MakeRequestData('{{ route('proyecto-observacion.configurar', [$item->OBSE_ID]) }}', '#bigmodal-content', true, '#bigmodal-used')">
                                <i class="fas fa-cogs"></i> &nbsp; Configuracion
                            </button>
                        @endif
                    </div>

                    <div class="col-12">
                        <div class="row">

                            <div class="col-sm-12 col-md-6">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                            {{ \Carbon\Carbon::parse($item->OBSE_FCREACION)->format('d/m/Y h:i a') }}
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPO_OBSERVACION }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Tipo observaciones</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                            @if ($item->OBSE_LEGALES == 0)
                                                <span class="badge bg-light">No aplicado </span>
                                            @else
                                                <span class="badge bg-info">Aplicado</span>
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Observaciones legales</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                            @if ($item->OBSE_TECNICAS == 0)
                                                <span class="badge bg-light text-dark">No aplicado</span>
                                            @else
                                                <span class="badge bg-info">Aplicado</span>
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Observaciones técnicas</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0"> {{ $item->CATE_NOMBRE }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Proceso evaluado</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                @if (isset($item->COD_CORRESPONDENCIA) || $item->OBSE_FCREACION < '2024-01-18')
                                    Correspondencia:
                                    <p id="correspondencia{{$item->OBSE_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$item->COD_CORRESPONDENCIA}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$item->OBSE_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>
                                @else
                                   <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$item->OBSE_ID, 3])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                                @endif

                                &nbsp;&nbsp;&nbsp;&nbsp;
                                @if (!empty($item->COD_CORRESPONDENCIA) || !is_null($item->COD_CORRESPONDENCIA) || $item->OBSE_FCREACION < '2024-01-18')
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <div style="border: solid 1px black; border-radius:10px; margin-bottom: 10px">
                                                <p><strong>Identificador QR </strong></p> <p id="observacion{{$item->OBSE_ID}}">Observacion-{{$item->OBSE_ID}}</p>
                                            </div>

                                            <div class="contenedorqr"  id="contenedorqr{{$item->OBSE_ID }}"></div>

                                        </div>
                                        <div class="row my-0 py-0">
                                            <br>
                                            <button type="button" id="descargarQR{{$item->OBSE_ID }}"  onclick="descargarCodigoQR({{$item->OBSE_ID }})"  class="btn colorSea text-white">Descargar QR</button>
                                        </div>
                                    </div>
                                @else
                                    <h4 class="heartBeat">El código QR correspondiente al documento será generado al agregar la correspondencia</h4>
                                @endif
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">{{$item->OBSE_PLAZO}}</h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Plazo(días)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0"> {{ $item->OBSE_NOTAS }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Notas</p>
                                    </div>
                                </div>
                            </div>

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
        width:200px;
        padding-bottom:0px;
    }
</style>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<script>

  function descargarCodigoQR(idObservacion) {

    const contenedor = "contenedorqr" + idObservacion;

    const contenedorQR = document.getElementById(contenedor);
    var contenedorArchivo = 'observacion' + idObservacion;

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

            const elementos = document.querySelectorAll('p#observacionCargada');
            const valores = [];

            elementos.forEach((elemento) => {
                valores.push(elemento.textContent);
            });

            for(i=0; i<valores.length; i++){

                generarQR(valores[i]);

            }

        });



        function generarQR(idObservacion) {
            var contenedor = "#contenedorqr" + idObservacion;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/observaciones/firma/"  + idObservacion,
                render  : "canvas",
                background : "#ffffff",
                foreground : "#000000",
                width : 200,
                height: 200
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
