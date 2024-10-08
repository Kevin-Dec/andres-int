@foreach($plazoFianza as $key => $item)
<div id="itemFianza-{{$item->SOLF_ID}}">
    <p style="display: none" id="fianzaCargada">{{ $item->SOLF_ID }}</p>
    <div class="card shadow mb-3">
        <div class="card-body">
            <div class="row">

                <div class="col-12 px-2 py-2">
                    <div class="d-flex bd-highlight">
                        <div class="p-2 flex-grow-1 bd-highlight">

                            <div class="alert alert-primary" role="alert">
                                <i class="fas fa-info-circle text-info"></i> Estado del documento <strong>  {{ $item->ESTD_NOMBRE }}
                                    @if($item->SOLF_APROBADA == 1)
                                    {{ \Carbon\Carbon::parse($item->SOLF_FCREACION)->format('d/m/Y h:i a') }}</strong>
                                    @else
                                    <p></p>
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
                                @if($item->SOLF_ELABORADO != "1" && in_array(21, Session::get('privilegios')))
                                    <div class="col-6 pr-1">
                                        <button class="btn btn-warning mb-2" type="button"
                                            onclick="openModal('{{route('proyectos.fianza-modal-edit')}}', 'POST', '', 'Id/{{$item->SOLF_ID}}','Contenedor/itemFianza-{{$item->SOLF_ID}}')">
                                            Editar &nbsp; <i class="fas fa-pencil-alt"></i>
                                        </button>
                                    </div>
                                    <div class="col-6 pl-1">
                                        <button class="btn btn-danger mb-2" type="button">
                                            Eliminar &nbsp; <i class="fas fa-times"></i>
                                        </button>
                                    </div>


                                @endif
                            </div>

                            <div class="row p-2">
                                <div class="col-6 pl-1">
                                    @if(in_array(45,Session::get('privilegios')))
                                     <button class="btn btn-primary ms-2"
                                         onclick="MakeRequestData('{{ route('proyecto-solf.configurar', [$item->SOLF_ID]) }}', '#bigmodal-content', true, '#bigmodal-used')">
                                         <i class="fas fa-cogs"></i> &nbsp; Configuracion
                                     </button>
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
                                            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($item->SOLF_FCREACION)->format('d/m/Y h:i a') }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Fecha de emisión</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblSOLF_MONTO{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0"> ${{ $item->SOLF_MONTO }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Monto de fianza</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblSOLF_PLAZO{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->SOLF_PLAZO }} meses</h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Plaza de fianza</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblSOLF_ESTADO{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0">
                                                @if($item->SOLF_APROBADA == 0)
                                                <span class="badge bg-light text-dark">No aprobado </span>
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
                                            <h4 id="lblSOLF_FAPROBADA{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0">
                                                @if($item->SOLF_APROBADA == 1)
                                                {{ \Carbon\Carbon::parse($item->SOLF_FAPROBADA)->format('d/m/Y h:i a') }}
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
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4">
                            <div class="row">
                                <div class="col-sm-12 ">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblFOND_NOMBRE{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->FOND_NOMBRE }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Convenio para el cumplimiento de la compensación ambiental</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 ">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblCONV_MONTO{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0">$ {{ $item->CONV_MONTO }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Monto correspondiente convenio</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblCONV_PLAZO{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->CONV_PLAZO }} meses</h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Plazo correspondiente al convenio</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 ">
                                    <div class="my-1">
                                        <a id="lblSOLF_ADJUNTO{{ $item->SOLF_ID }}" target="_blank" href="{{ VerDocumento($item->SOLF_ADJUNTO, $item->SOLF_MIGRADA, $item->EVAL_ID, 'REQUERIMIENTO_FIANZA') }}" class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 id="lblSOLF_NOTAS{{ $item->SOLF_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->SOLF_NOTAS }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Notas</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-12 col-md-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0">{{$item->SOLF_PLAZO_DOC}}</h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Plazo(días)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4">
                            @if (isset($item->COD_CORRESPONDENCIA))
                                   Correspondencia:
                                   <p id="correspondencia{{$item->SOLF_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$item->COD_CORRESPONDENCIA}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$item->SOLF_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>

                                @else
                                   <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$item->SOLF_ID, 5])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                                @endif
                            <div class="row">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <div style="border: solid 1px black; border-radius:10px; margin-bottom: 10px">
                                                <p><strong>Identificador QR </strong></p> <p id="fianza{{$item->SOLF_ID}}">fianza-{{$item->SOLF_ID}}</p>
                                            </div>

                                            <div class="contenedorqr "  id="contenedorqr{{$item->SOLF_ID }}"></div>

                                        </div>
                                        <div class="row my-0 py-0">
                                            <br>
                                            <button type="button" id="descargarQR{{$item->SOLF_ID}}"  onclick="descargarCodigoQR({{$item->SOLF_ID}})"  class="btn colorSea text-white">Descargar QR</button>
                                        </div>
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

  function descargarCodigoQR(idFianza) {

    const contenedor = "contenedorqr" + idFianza;

    const contenedorQR = document.getElementById(contenedor);
    var contenedorArchivo = 'fianza' + idFianza;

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

            const elementos = document.querySelectorAll('p#fianzaCargada');
            const valores = [];

            elementos.forEach((elemento) => {
                valores.push(elemento.textContent);
            });

            for(i=0; i<valores.length; i++){

                generarQR(valores[i]);

            }

        });



        function generarQR(idFianza) {
            var contenedor = "#contenedorqr" + idFianza;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/fianza/firma/"  + idFianza,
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



