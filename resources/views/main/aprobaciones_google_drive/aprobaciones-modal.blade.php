<div class="card">
    <label id="lblAddAprobacion" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <form id="FormAgregarAprobacion" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                            <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Seleccionar aprobacion: </label>
                                <select class="form-select" name="estadoAprobacion" id="estadoAprobacion" required>
                                    @foreach ($estadoAprobacion as $estadoAprob)
                                        <option value="{{ $estadoAprob->ID_ESTADO_APROBACION }}">{{$estadoAprob->ESTADO}}</option>
                                    @endforeach
                                </select>
                            </div>
                       </div>

                        <div class="mb-3">
                            <label class="form-label">Respuesta:  </label>
                            <textarea class="form-control" id="respuesta" name="respuesta" rows="3"  required></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" class="form-control" id="ID_APROBACION" name="ID_APROBACION" value="{{$ID_APROBACION}}">

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('aprobacion.aprobar') }}', '', true, '', 'POST', 1,'#FormAgregarAprobacion', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>
