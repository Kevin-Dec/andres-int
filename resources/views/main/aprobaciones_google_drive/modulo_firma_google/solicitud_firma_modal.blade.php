<div class="card">
    <label id="lblAddSolicitudFirma" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

        <form id="FormSolicitudFirma" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">


                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Seleccionar tipo de documento: </label>
                                <select class="form-select" name="tipoDocumento" id="tipoDocumento" required>
                                    @foreach ($tiposDocumentos as $tipoDocumento)
                                        <option value="{{ $tipoDocumento->ID_TIPO_DOCUMENTO_GOOGLE }}">{{$tipoDocumento->TIPO_DOCUMENTO}}</option>
                                    @endforeach
                                </select>
                            </div>
                       </div>


                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Adjuntar documento: </label>
                                <input type="file" class="form-control" name="doc_firmar" id="doc_firmar"  onchange="validarArchivoPDF(this)" required>
                                <div id="mensajeError" style="color: red; display: none;">Tener en cuenta: El documento que adjuntes aquí debe ser en formato PDF.</div>
                            </div>
                        </di>

                        <div class="mb-3">
                            <label class="form-label">Comentarios:  </label>
                            <textarea class="form-control" id="comentarios" name="comentarios" rows="3"  required></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('google.solicitudFirma-save') }}', '', true, '', 'POST', 1,'#FormSolicitudFirma', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>

    </div>
</div>


<script>
    function validarArchivoPDF(input) {
        var archivo = input.files[0];
        if (archivo) {
            var extension = archivo.name.split('.').pop().toLowerCase();
            if (extension !== 'pdf') {
                document.getElementById('mensajeError').style.display = 'block';
                input.value = '';
            } else {
                document.getElementById('mensajeError').style.display = 'none';
            }
        }
    }
</script>






