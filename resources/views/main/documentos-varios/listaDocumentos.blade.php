

<div class="col-12 row m-auto">
    @foreach($documentos as $documento)
        <div class="card-body shadow m-2 bg-white col-xl-5 col-md-5 col-sm-12 p-0">

            <div class="p-2">
                <div class="text colorTextSea"><strong>Identificador QR: </strong> <span id="identificador{{$documento->DOCVAR_ID}}">identificador-{{$documento->DOCVAR_ID}}</span>

                   &nbsp;&nbsp;&nbsp;&nbsp;
                     @if(isset($documento->COD_CORRESPONDENCIA) || $documento->DOCVAR_FECHA < '2024-01-18')
                         Correspondencia:
                        <p id="correspondencia{{$documento->DOCVAR_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$documento->COD_CORRESPONDENCIA}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$documento->DOCVAR_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>

                    @else
                         <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$documento->DOCVAR_ID, 4])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                     @endif

                </div>
            </div>

            @if ($documento->DOCVAR_ELABORADO !=0)
                <div class="d-flex justify-content-end" style="padding-bottom: 15px; padding-right:10px">
                    <span class="badge bg-warning">Elaboración finalizada</span>
                </div>
            @endif

            <hr class="mt-0 mb-1 col-12">
            <div class="row p-3">
                <div class="col-xl-9 col-md-12 col-sm-12">
                    <p style="display: none" id="documentoVarioCargadoqr">{{ $documento->DOCVAR_ID }}</p>

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Nombre del documento: </strong></div>
                        <div class="small" id="proceso">{{$documento->DOCVAR_NOMBREDOC}}</div>
                    </div>

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Fecha: </strong></div>
                        <div class="small">{{$documento->DOCVAR_FECHA}}</div>
                    </div>

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Tipo documento: </strong></div>
                        <div class="small">{{$documento->TIPD_NOMBRE}}</div>
                    </div>

                </div>

                <div class="col-xl-3 col-md-12 cols-sm-12 mt-3">
                    <a class="btn colorSea"  href="{{route('obtener.documento-varios',[$documento->DOCVAR_ID])}}"  target="_blank"><i class="fas fa-cloud-download-alt text-white"></i></a>
                        @if ($documento->DOCVAR_ELABORADO !=1)
                            <button class="btn btn-warning" onclick="MakeRequestData('{{route('modal.qr-editar',[$documento->DOCVAR_ID])}}', '#modal-content', true, '#modal-used')">Editar</button>
                        @endif



                    <div class="my-1">
                        <div class="">
                            <div class="contenedorqrvarios"  id="contenedorqrvarios{{$documento->DOCVAR_ID}}">
                            </div>
                        </div>
                        <div class="row my-0 py-0">
                            <br>
                            <button type="button" id="descargarQR{{$documento->DOCVAR_ID}}"  onclick="descargarCodigoQR({{$documento->DOCVAR_ID}})"  class="btn colorSea text-white">Descargar QR</button>
                        </div>
                    </div>

                </div>

                <div class="col-xl-3 col-md-12 cols-sm-12 mt-3">

                </div>

                <hr class="mt-3 mb-1 col-12">

                <div class="col-12">
                    <div class="small"><strong>Notas: </strong></div>
                    <div class="small text-justify">{{$documento->DOCVAR_NOTA}}</div>
                </div>

            </div>
        </div>

    @endforeach



<script>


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







