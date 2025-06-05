@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'GENERADOR QR DOCUMENTOS VARIOS')
@section("scripts")
   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
   <script src="https://storage.googleapis.com/documentos-varios/LIBRERIAS/jquery.qrcode.min.js" type="text/javascript"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" >
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
@section('content')

<div class="col-12">
        @csrf
        <div class="card">
            <div id="#detalle"></div>
            <div class="card-header">
                <h3 class="card-title">Visor de documentos</h3>
                <div class="ms-auto text-muted">

                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscar" id="buscar" class="form-control"   placeholder="Buscar..."
                                    onkeyup="">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>


                            </div>
                        </div>
                        <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('modal.qr')}}', '#modal-content', true, '#modal-used')">Nuevo documento</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="DivDocumentosQr">
            @include('main.documentos-varios.listaDocumentos')
        </div>
</div>
@endsection


<style>
    .contenedorqrvarios {
        margin: 0;
        padding: 0;
        width:170px;
        padding-bottom:0px;


    }
</style>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>


<script>

        function descargarCodigoQR(idDocumento) {

            const contenedor = "contenedorqrvarios" + idDocumento;

            const contenedorQR = document.getElementById(contenedor);
            var contenedorArchivo = 'identificador' + idDocumento;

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

                    const elementos = document.querySelectorAll('p#documentoVarioCargadoqr');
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
            var contenedor = "#contenedorqrvarios" + idDocumento;

            $(contenedor).qrcode({
                text    : "https://seadec.ambiente.gob.sv/visualizador/varios/documentos/firma/"  + idDocumento,
                render  : "canvas",
                background : "#ffffff",
                foreground : "#000000",
                width : 170,
                height: 170
            });

        }

 </script>
