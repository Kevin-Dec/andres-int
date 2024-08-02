<div class="card">
    <label id="lblAddSolicitudFirma" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

        <form id="FormRechazoFirmaDocumento" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">

                        <h4>Rechazar firma de documento</h4>

                        <div class="alert alert-primary" role="alert">
                            Ten en cuenta que al rechazar esta firma , el proceso de firma completo se abortará y el sistema enviará notificación a todos los firmantes
                            que ya hayan completado su proceso de firma en este documento.
                          </div>


                        <input hidden class="form-control" id="asignacion" name="asignacion" value="{{ $asignacion }}"  required></input>

                        <div class="mb-3">
                            <label class="form-label">Comentarios:  </label>
                            <textarea class="form-control" id="comentariosRechazo" name="comentariosRechazo" rows="3"  required></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('google.abortarProcesoFirma') }}', '', true, '', 'POST', 1,'#FormRechazoFirmaDocumento', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>

    </div>
</div>
