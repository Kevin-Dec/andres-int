<div class="card">
    <label id="lblAddActividad" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <form id="FormAgregarActividad" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Nombre actividad: </label>
                            <input type ="text" class="form-control" id="nombreActividad" name="nombreActividad"  required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notas </label>
                            <textarea class="form-control" id="notaActividad" name="notaActividad" rows="3" ></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('programacion.agregarActividad') }}', '', true, '', 'POST', 1,'#FormAgregarActividad', true)" class="btn btn-primary mx-4">
                    Agregar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>