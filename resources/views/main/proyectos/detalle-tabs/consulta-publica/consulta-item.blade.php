<div class="card shadow mb-3" id="consulta-{{$item->CONP_ID}}">
    <p style="display: none" id="consultaCargada">{{ $item->CONP_ID }}</p>
    <div class="card-body">
        <div class="row">

            <div class="col-12 px-2 py-2">
                <div class="d-flex bd-highlight">
                    <div class="p-2 flex-grow-1 bd-highlight">
                        @if ($item->CONP_APROBADA == 1)
                            <div class="alert alert-primary" role="alert">
                                <i class="fas fa-info-circle text-info"></i> Estado del documento <strong>
                                    {{ $item->ESTD_NOMBRE }}
                                    {{ \Carbon\Carbon::parse($item->CONP_FAPROBADA)->format('d/m/Y h:i a') }}</strong>
                            </div>
                        @else
                            <p></p>
                        @endif

                        @if ($item->FIRMA_ELECTRONICA == 1)
                            <div class="alert alert-info" role="alert">
                                <strong>Documento firmado digitalmente(FEC)</strong><img src="https://documentos-varios.s3.amazonaws.com/sea/firmaDigital.png" width="40" height="40">
                            </div>
                        @endif

                    </div>
                    <div class="p-2 bd-highlight">
                        <div class="row p-2">

                            <div class="col-6 pr-1">
                                <button
                                    class="btn btn-warning mb-2" type="button"
                                    onclick="MakeRequestData('{{route('modal-consulta-publica', [$item->CONP_ID])}}', '#modal-content', true, '#modal-used')"
                                    >
                                    Editar &nbsp; <i class="fas fa-pencil-alt"></i>
                                </button>
                            </div>
                            <div class="col-6 pl-1">

                                {{-- <button class="btn btn-danger mb-2" type="button">
                                    Eliminar &nbsp; <i class="fas fa-times"></i>
                                </button> --}}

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
                                            {{ \Carbon\Carbon::parse($item->CONP_FCREACION)->format('d/m/Y h:i a') }}
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Emisión de nota</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0"> {{ $item->CONP_TIPO }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Tipo de consulta</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                            @if ($item->CONP_APROBADA == 0)
                                                <span class="badge bg-danger">No aprobado </span>
                                            @else
                                                <span class="badge bg-info">Aprobado</span>
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Estado</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">
                                            @if ($item->CONP_APROBADA == 1)
                                                {{ \Carbon\Carbon::parse($item->CONP_FAPROBADA)->format('d/m/Y h:i a') }}
                                            @else
                                                <p></p>
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha de aprobación</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0"> {{ $item->CONP_NOTAS }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Notas</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">{{$item->CONP_PLAZO}}</h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Plazo(días)</p>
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
                                        @if (isset($item->CONP_FINICIO))
                                            <h4 id="lblCONP_FINICIO" class="font-weight-bold my-0 py-0">
                                                {{ \Carbon\Carbon::parse($item->CONP_FINICIO)->format('d/m/Y') }}
                                            </h4>
                                        @else
                                            <p></p>
                                        @endif
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha Inicio</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        @if (isset($item->CONP_FFIN))
                                            <h4 id="lblCONP_FFIN" class="font-weight-bold my-0 py-0">
                                                {{ \Carbon\Carbon::parse($item->CONP_FFIN)->format('d/m/Y') }}
                                            </h4>
                                        @else
                                            <p></p>
                                        @endif
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Fecha Fin</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 id="lblCONP_LUGAR" class="font-weight-bold my-0 py-0">
                                            {{ $item->CONP_LUGAR }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Lugar</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 ">
                                <div class="my-1">
                                    <a target="_blank" href="{{ VerDocumento($item->CONP_ADJUNTO, $item->CONP_MIGRADO, $item->EVAL_ID, 'CONSULTA_PUBLICA') }}"
                                        class="btn btn-outline-secondary">
                                        <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="col-sm-12 col-md-4">
                        <div class="row">
                            <div class="col-sm-12 ">

                                @if (isset($item->COD_CORRESPONDENCIA_CP) || $item->CONP_FCREACION < '2024-01-18')
                                  Correspondencia:
                                   <p id="correspondencia{{$item->CONP_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$item->COD_CORRESPONDENCIA_CP}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$item->CONP_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>
                                @else
                                   <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$item->CONP_ID, 6])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                                @endif
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                @if(!empty($item->COD_CORRESPONDENCIA_CP) || !is_null($item->COD_CORRESPONDENCIA_CP) || $item->CONP_FCREACION < '2024-01-18')

                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <div style="border: solid 1px black; border-radius:10px; margin-bottom: 10px">
                                                    <p><strong>Identificador QR </strong></p> <p id="consulta{{$item->CONP_ID}}">consultaPublica-{{$item->CONP_ID}}</p>
                                                </div>

                                                <div class="contenedorqr "  id="contenedorqr{{$item->CONP_ID }}"></div>

                                            </div>
                                            <div class="row my-0 py-0">
                                                <br>
                                                <button type="button" id="descargarQR{{$item->CONP_ID}}"  onclick="descargarCodigoQR({{$item->CONP_ID}})"  class="btn colorSea text-white">Descargar QR</button>
                                            </div>
                                        </div>

                                @else
                                        <h4 class="heartBeat">El código QR correspondiente al documento de consulta pública será generado al agregar la correspondencia</h4>
                                @endif

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>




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

  function descargarCodigoQR(idConsulta) {

    const contenedor = "contenedorqr" + idConsulta;

    const contenedorQR = document.getElementById(contenedor);
    var contenedorArchivo = 'consulta' + idConsulta;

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

            const elementos = document.querySelectorAll('p#consultaCargada');
            const valores = [];

            elementos.forEach((elemento) => {
                valores.push(elemento.textContent);
            });

            for(i=0; i<valores.length; i++){

                generarQR(valores[i]);

            }

        });



        function generarQR(idConsultaPublica) {
            var contenedor = "#contenedorqr" + idConsultaPublica;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/consultaPublica/firma/"  + idConsultaPublica,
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
