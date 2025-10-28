<script>
    function setCheckStatus(IdSet, Check) {
        if ($(Check).prop('checked')) {
            $(IdSet).val(1);
        } else {
            $(IdSet).val(0);
        }
    }
</script>

<label class="d-none" id="lblConsultAsk" hidden>¿Estas seguro que quieres agregar un nuevo documento?</label>
@foreach ($consultasPublicas as $key => $item)
    @include('main.proyectos.detalle-tabs.consulta-publica.consulta-item')
@endforeach


<div class="card shadow mt-3">
    <div class="row p-3">
        <div class="col-12 d-flex justify-content-between">
            <h3>Documentos relacionados a la consulta pública</h3>

            @if (Session::get('EvalActual')->CATE_ID == 3)
                <button class="btn btn-primary mb-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseAddDocConsultaPublica" aria-expanded="false"
                    aria-controls="collapseAddDocConsultaPublica">
                    Nuevo documento &nbsp; <i class="fas fa-plus"></i>
                </button>
            @endif

        </div>
        <div class="col-12">

            @if (Session::get('EvalActual')->CATE_ID == 3)
                <div class="pb-4 ">
                    <div class="collapse" id="collapseAddDocConsultaPublica">
                        <div class="card card-body bg-light">
                            <div class="col-12 ">
                                <form id="form_doc_consulta_publica" action="{{ route('documento.guardar') }}"
                                    method="post" enctype="multipart/form-data" novalidate>
                                    <div class="row">
                                        @csrf
                                        <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID"
                                            value="{{ $PROY_ID }}">
                                        <input type="hidden" class="form-control" name="EVAL_ID" id="EVAL_ID"
                                            value="{{ $EVAL_ID }}">
                                        <input type="hidden" class="form-control" name="TABLA_REFERENCIA"
                                            id="TABLA_REFERENCIA" value="CONSULTA_PUBLICA">

                                        <div class="col-sm-12 col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label"> Tipo de documento </label>
                                                <select class="form-select" name="TIPD_ID" id="TIPD_ID" required>
                                                    @foreach ($tipoDocumento as $item)
                                                        <option value="{{ $item->TIPD_ID }}">{{ $item->TIPD_NOMBRE }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label"> Notas </label>
                                                <textarea class="form-control" name="DOCU_NOTA" id="DOCU_NOTA" cols="4" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label"> Documento adjunto </label>
                                                <input type="file" class="form-control" name="DOCU_ADJUNTO"
                                                    id="DOCU_ADJUNTO">
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-auto">
                                                <button
                                                    onclick="saveDocument( '{{ route('documento.guardar') }}', 'item_nuevo_consulta-publica', 'form_doc_consulta_publica', 1,'NeedAsk/#lblConsultAsk','DOCU_NOTA/textarea','DOCU_ADJUNTO/input')"
                                                    class="btn btn-success mb-2" type="button" data-bs-toggle="collapse"
                                                    data-target="#collapseAddDocConsultaPublica" aria-expanded="false"
                                                    aria-controls="collapseAddDocConsultaPublica">
                                                    Guardar &nbsp; <i class="fas fa-save"></i>
                                                </button>
                                            </div>
                                            <div class="col-auto">
                                                <button class="btn btn-outline-dark mb-2" type="button"
                                                    data-bs-toggle="collapse" data-target="#collapseAddDocConsultaPublica"
                                                    aria-expanded="false" aria-controls="collapseAddDocConsultaPublica">
                                                    Cancelar &nbsp; <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            @endif


            @foreach ($documentos as $key => $item)
                @include(
                    'main.proyectos.detalle-tabs.consulta-publica.item-consulta-publica'
                )
            @endforeach

            <div id="item_nuevo_consulta-publica">
            </div>
        </div>
    </div>
</div>

<script>
    bootstrapValidate('#DOCU_NOTA', 'require: Es necesario que ingrese una nota.');
</script>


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
