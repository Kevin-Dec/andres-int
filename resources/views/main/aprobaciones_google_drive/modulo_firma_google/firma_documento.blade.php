@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'Firmar Documento')
@section("scripts")

   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
   <script src="https://documentos-varios.s3.amazonaws.com/sea/jquery.qrcode.min.js"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   <script type="text/javascript"  src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.8.335/pdf.min.js"></script>
   <script type="text/javascript"  src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.8.335/pdf.worker.min.js"></script>

   <script type="text/javascript">
        $(document).ready(function() {
            $('.selectBusqueda').select2({


            });
        });
    </script>

    <style>

            #pdf-viewer canvas {
                display: block;
                margin: 5 auto;
            }


            #identificadorCanvas {

                box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            }


            .fixed-header {

                position: fixed;
                top: 0;
                width: 100%;
                z-index: 99;
            }


            #progress-bar-container {

                width: 100%;
                height: 20px;
                background-color: #f0f0f0;
                border-radius: 4px;
                margin-bottom: 10px;
            }

            #progress-bar {

                height: 100%;
                background-color: #4caf50;
                width: 0;
                border-radius: 4px;
                transition: width 0.3s ease-in-out;
            }

    </style>


<script>

    function cargando() {
        let timerInterval;
        Swal.fire({
            title: "Cargando...",
            html: "obteniendo documento a firmar...",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
            willClose: () => {
                clearInterval(timerInterval);
            }
        });
    }

    function initPDFViewer() {
        var container = document.getElementById('pdf-viewer');
        var canvasArray = [];
        var overlayCanvasArray = [];

        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.8.335/pdf.worker.min.js';

        var solicitudFirma = document.getElementById("solicitudFirmaId").textContent;
        cargando();
        $.ajax({
            type: "GET",
            url: '{{ route("google.documentoObtenerUrl") }}' + '/' + solicitudFirma,
            success: function(response) {
                Swal.fire({
                    title: "¡Éxito!",
                    text: "El documento ha sido obtenido exitosamente.",
                    icon: "success",
                    timer: 3000,
                    timerProgressBar: true
                });

                var pdfData = atob(response.data);
                var dataArray = new Uint8Array(new ArrayBuffer(pdfData.length));
                for (var i = 0; i < pdfData.length; i++) {
                    dataArray[i] = pdfData.charCodeAt(i);
                }

                pdfjsLib.getDocument(dataArray).promise.then(function(pdf) {
                    var totalPages = pdf.numPages;

                    var totalPags = document.getElementById("paginasTotal");
                    totalPags.textContent = totalPages;

                    var promises = [];

                    // Crear todas las promesas para cargar las páginas del PDF
                    for (var pageNum = 1; pageNum <= totalPages; pageNum++) {
                        promises.push(pdf.getPage(pageNum).then(function(page) {
                            var viewport = page.getViewport({ scale: 1 });

                            var canvas = document.createElement('canvas');
                            canvas.id = 'identificadorCanvas';
                            var context = canvas.getContext('2d');

                            canvas.height = viewport.height;
                            canvas.width = viewport.width;

                            var pageCanvasPair = { canvas: canvas, context: context, pageNum: pageNum };

                            canvasArray.push(pageCanvasPair); // Agregar canvas y contexto al array

                            return page.render({
                                canvasContext: context,
                                viewport: viewport
                            }).promise.then(function() {


                                return pageCanvasPair;


                            });
                        }));
                    }

                    // Esperar a que se completen todas las promesas antes de continuar
                    Promise.allSettled(promises).then(function(results) {
                        // Ordenar los resultados según el número de página
                        results.sort((a, b) => a.value.pageNum - b.value.pageNum);

                        // Agregar los canvas al contenedor en el orden correcto
                        results.forEach(function(result, index) {
                            container.appendChild(result.value.canvas);

                            // Aplicar margen entre las páginas del PDF
                            if (index > 0) {
                                result.value.canvas.style.marginTop = '5px';
                                result.value.canvas.style.marginBottom = '5px';
                            }

                            // Crear un canvas de superposición para cada página del PDF
                            var overlayCanvas = document.createElement('canvas');
                            overlayCanvas.id = 'overlayCanvas_' + index;
                            overlayCanvas.width = result.value.canvas.width;
                            overlayCanvas.height = result.value.canvas.height;
                            overlayCanvas.style.position = 'absolute';
                            overlayCanvas.style.left = result.value.canvas.offsetLeft + 'px';
                            overlayCanvas.style.top = result.value.canvas.offsetTop + 'px';
                            overlayCanvas.style.marginTop = '5px'; // Aplicar margen entre las páginas del PDF
                            overlayCanvas.style.marginBottom = '5px';
                            container.appendChild(overlayCanvas);
                            overlayCanvasArray.push(overlayCanvas);

                            // Agregar evento de clic y lógica de cálculo de coordenadas para cada canvas de superposición
                            overlayCanvas.addEventListener('click', function(event) { //2.87
                                var rectWidthInches = 2.62;
                                var rectHeightInches = 0.78;

                                // Obtener las coordenadas del clic en el canvas de superposición actual
                                var rectX = event.offsetX;
                                var rectY = event.offsetY;

                                // Calcular las coordenadas del rectángulo en relación al tamaño del documento
                                var docWidth = result.value.canvas.width;
                                var docHeight = result.value.canvas.height;
                                var rectXInches = rectX / docWidth * result.value.canvas.width / 72;
                                var rectYInches = (1 - rectY / docHeight) * result.value.canvas.height / 72 - rectHeightInches;

                                // Convertir las coordenadas a píxeles
                                var left = Math.round(rectXInches * 72);
                                var top = Math.round(rectYInches * 72);
                                var right = left + Math.round(rectWidthInches * 72);
                                var bottom = top + Math.round(rectHeightInches * 72);

                                console.log("#######################################################");
                                console.log("Coordenadas en píxeles del rectángulo:");
                                console.log("Vértice superior izquierdo (X, Y):", left, top);
                                console.log("Vértice inferior derecho (X, Y):", right, bottom);
                                console.log("#######################################################");


                                var textoPosicion = document.getElementById("position");
                                var numeroDePagina = document.getElementById("npage");
                                textoPosicion.textContent = left + "," + top + "," + right + "," + bottom;
                                numeroDePagina.textContent = index;

                                clearAllRectangles(overlayCanvasArray);

                                var text = "Su firma irá aquí";
                                drawDashedRect(overlayCanvasArray[index].getContext('2d'), rectX, rectY, rectWidthInches * 72, rectHeightInches * 72, text);
                            });
                        });
                    });
                });
            },
            error: function(error) {
                Swal.fire({
                    title: "Error",
                    text: "Ocurrió un error al obtener el documento.",
                    icon: "error",
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        });
    }

    function clearAllRectangles(overlayCanvasArray) {
        overlayCanvasArray.forEach(function(overlayCanvas) {
            var context = overlayCanvas.getContext('2d');
            context.clearRect(0, 0, overlayCanvas.width, overlayCanvas.height);
        });
    }

    function drawDashedRect(context, x, y, width, height, text) {
        context.clearRect(0, 0, context.canvas.width, context.canvas.height);
        context.setLineDash([5, 5]); // Establecer el patrón de línea punteada
        context.strokeRect(x, y, width, height); // Dibujar el rectángulo punteado

            // Dibujar texto dentro del rectángulo
        context.font = '12px Arial';
        context.fillStyle = 'blue';
        var textWidth = context.measureText(text).width;
        var textX = x + (width - textWidth) / 2;
        var textY = y + height / 2;


        context.fillText(text, textX, textY);

    }

    initPDFViewer();

</script>

@endsection
@section('content')

<div class="col-12">

    <div class="card">
    <div id="#detalleAprobacion"></div>
    <div class="card-header sticky-top bg-white" id="fixed-header">
        <h3 class="card-title">Visor documento</h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <p class="me-3">Posición: <span id="position" style="font-weight: 2px"></span></p>
                <p class="me-3">Total páginas: <span id="paginasTotal"></span></p>
                <p class="me-3">Página actual: <span id="npage"></span></p>
                <p class="me-3">Solicitud firma: <span id="solicitudFirmaId">{{ $solicitudFirmaId }}</span></p>

                @if($completado == 0)
                   <button class="btn colorSea text-white me-3" onclick="firmar()">Firmar</button>&nbsp;
                @endif

            </div>
        </div>
    </div>



    <div id="pdf-viewer">

    </div>
</div>

@endsection

<script>

        function firmar() {

                var textoPosicionFirma = document.getElementById("position").textContent;
                var numeroDePaginaFirmar = document.getElementById("npage").textContent;
                var solicitudFirmaId = document.getElementById("solicitudFirmaId").textContent;

                if(textoPosicionFirma == '') {

                    Swal.fire({
                        title: '¡Error!',
                        text: '¡Para firmar el documento necesitas antes dar "click" en el área donde quieres que se estampe tu firma!',
                        icon: 'error'
                    });


                } else {

                    var url = '{{ route('google.fecModal', ['position'=>':textoPosicionFirma','npage'=>':numeroDePaginaFirmar', 'solicitudFirmaId'=>':solicitudFirma'])}}';
                    url = url.replace(':textoPosicionFirma', textoPosicionFirma);
                    url = url.replace(':numeroDePaginaFirmar',numeroDePaginaFirmar);
                    url = url.replace(':solicitudFirma',solicitudFirmaId);
                    MakeRequestData(url,'#modal-content', true, '#modal-used');

                }

        }


        window.addEventListener('scroll', function() {
        var header = document.getElementById('fixed-header');
        var scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 80) {
            header.classList.add('fixed');
        } else {
            header.classList.remove('fixed');
        }
    });

</script>





