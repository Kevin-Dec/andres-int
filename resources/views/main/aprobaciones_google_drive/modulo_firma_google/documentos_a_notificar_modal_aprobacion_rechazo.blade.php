<div class="card">
    <label id="lblAddSolicitudFirma" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

        <form id="FormRechazoAprobacionDocumentoNotificar" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">

                        <h4>{{ $Titulo }}</h4>


                        <input hidden class="form-control" id="solicitudFirmaId" name="solicitudFirmaId" value="{{ $solicitudFirmaId }}"  required></input>
                        <input hidden class="form-control" id="tipoRechazoAprob" name="tipoRechazoAprob" value="{{ $tipoRechazoAprob }}"  required></input>


                        <div class="mb-3">
                            <label class="form-label">Comentario  </label>
                            <textarea class="form-control" id="comentarioDocuNotificar" name="comentarioDocuNotificar" rows="3"  required></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('google.documentosNotificar-save') }}', '', true, '', 'POST', 1,'#FormRechazoAprobacionDocumentoNotificar', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>

    </div>
</div>






