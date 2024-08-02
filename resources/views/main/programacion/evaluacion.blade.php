<div class="card">
    <label id="lblAddEvaluacion" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <form id="FormAgregarEvaluacion" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                            <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Seleccionar Evaluacion: </label>
                                <select class="form-select" name="estadoProgramacion" id="estadoProgramacion" required>
                                    @foreach ($estados as $item)
                                        <option value="{{ $item->ID_ESTADO_PROG }}">{{$item->ESTADO}}</option>
                                    @endforeach
                                </select>
                            </div>
                       </div>

                        <div class="mb-3">
                            <label class="form-label">Observaciones </label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" ></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" class="form-control" id="idProgramacionTecnico" name="idProgramacionTecnico" value="{{$idProgramacion}}">

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('programacion.evaluacion-guardar') }}', '', true, '', 'POST', 1,'#FormAgregarEvaluacion', true)" class="btn btn-primary mx-4">
                    Evaluar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>