<div>
    <div class="card shadow p-3">
        <div class="col-12 d-flex justify-content-between">
            <h3>Documentación ingresada</h3>
        </div>

        <div class="card-body">
            <div class="accordion" id="accordion-documentos">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-1">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="false">
                            Documentos Recibidos
                        </button>
                    </h2>
                    <div id="collapse-1" class="accordion-collapse collapse" data-bs-parent="#accordion-documentos" style="">
                        <div class="accordion-body pt-0">
                            <div class="accordion-body pt-0">
                                <div class="row">
                                    <div class="col-12 d-flex justify-content-between">

                                        @if (in_array(23, Session::get('privilegios')))
                                            <button class="btn btn-primary mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseAddDocEntrada" aria-expanded="false" aria-controls="collapseAddDocEntrada"
                                                onclick="MakeRequestData('{{route('tabDocs-modal')}}', '#modal-content', true, '#modal-used', 'POST', 2, '', false, false, ['Tipo/0', 'Id/0', 'Total/{{count($Entradas)}}', 'Contenedor/#tabdocs-entradas'])">
                                                Nuevo documento &nbsp; <i class="fas fa-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                    <div class="col-12">

                                        <div class="col-12 p-0 m-0"  id="tabdocs-entradas">

                                            @if(count($Entradas) >  0)
                                                @foreach($Entradas as $key => $item)
                                                    @include('main.proyectos.detalle-tabs.documentos.item-documentosE')
                                                @endforeach
                                            @else
                                                <div class="card px-4 py-3" id="contenidoDocumentos"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></div>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            </div>{{-- fin del accordion-body --}}
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-2">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="true">
                            Documentos a entregar
                        </button>
                    </h2>
                    <div id="collapse-2" class="accordion-collapse collapse show" data-bs-parent="#accordion-documentos" style="">
                        <div class="accordion-body pt-0">
                            <div class="row">
                                <div class="col-12 d-flex justify-content-between">
                                    <button class="btn btn-primary mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseAddDocSalida" aria-expanded="false" aria-controls="collapseAddDocSalida"
                                    onclick="MakeRequestData('{{route('tabDocs-modal')}}', '#modal-content', true, '#modal-used', 'POST', 2, '', false, false, ['Tipo/1', 'Id/0', 'Total/{{count($Salidas)}}', 'Contenedor/#tabdocs-salidas'])">
                                        Nuevo documento &nbsp; <i class="fas fa-plus"></i>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <div class="col-12 p-0 m-0"  id="tabdocs-salidas">

                                        @if(count($Salidas) >  0)
                                            @foreach($Salidas as $key => $item)
                                                @include('main.proyectos.detalle-tabs.documentos.item-documentosS')
                                            @endforeach
                                        @else
                                            <div class="card px-4 py-3" id="contenidoDocumentos"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></div>
                                        @endif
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

  function descargarCodigoQR(idDocumento) {

    const contenedor = "contenedorqr" + idDocumento;

    const contenedorQR = document.getElementById(contenedor);
    var contenedorArchivo = 'documento' + idDocumento;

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

            const elementos = document.querySelectorAll('p#documentoCargadoqr');
            const valores = [];
            console.log(elementos);

            elementos.forEach((elemento) => {
                valores.push(elemento.textContent);
            });

            for(i=0; i<valores.length; i++){

                generarQR(valores[i]);

            }

        });


        function generarQR(idDocumento) {
            var contenedor = "#contenedorqr" + idDocumento;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/otros/documentos/firma/"  + idDocumento,
                render  : "canvas",
                background : "#ffffff",
                foreground : "#000000",
                width : 200,
                height: 200
            });

        }

 </script>


