
<div class="card">
    <label id="lblAddTecnico" class="d-none">¿Estas seguro que quieres agregar un nuevo tecnico al proyecto?</label>
    <div class="card-body">
        <form id="FormTecnicoPermiso" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <input type="text" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $datos['idEvaluacion'] }}" hidden>
                <input type="text" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $datos['idDetalle'] }}" hidden>

                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Grupo Evaluador </label>

                            <select class="form-select" name="GRUE_ID" id="GRUE_ID" onchange="filterSelectorToEachAnother( '{{route('tecnicos-por-grupo')}}' ,'GRUE_ID', 'TECN_ID')" required>
                                @foreach ($datos['grupos'] as $item)
                                    <option value="{{ $item->GRUE_ID }}">{{$item->GRUE_NOMBRE}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Técnico a asignar </label>
                            <select class="form-select" name="TECN_ID" id="TECN_ID" required>
                                @foreach ($datos['tecnicos'] as $item)
                                    <option value="{{ $item->TECN_ID }}">{{$item->TECN_ALIAS}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Tipo de asignación </label>
                            <select class="form-select" name="TIPA_ID" id="TIPA_ID" required>
                                @foreach ($datos['tipoAsignacion'] as $item)
                                    <option value="{{ $item->TIPA_ID }}">{{$item->TIPA_NOMBRE}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Notas </label>
                            <textarea class="form-control" id="TECP_NOTA" name="TECP_NOTA" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('tecnico-proyecto.guardar') }}', '', true, '', 'POST', 1,'#FormTecnicoPermiso', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>
