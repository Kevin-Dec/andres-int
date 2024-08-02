<div class="card">
    <label id="lblAddProgramacion" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <form id="FormAgregarProgramacion" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Seleccionar Grupo Evaluador </label>

                            <select class="form-select" name="GRUE_ID" id="GRUE_ID" onchange="filterSelectorToEachAnother( '{{route('tecnicos-por-grupo')}}' ,'GRUE_ID', 'TECN_ID')" required>
                                @foreach ($datos['grupos'] as $item)
                                    <option value="{{ $item->GRUE_ID }}">{{$item->GRUE_NOMBRE}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Seleccionar Técnico </label>
                            <select class="form-select" name="TECN_ID" id="TECN_ID" onchange="filterSelectorProyectos('{{route('proyectos-por-tecnico')}}','TECN_ID','PROY_ID')" required>
                                @foreach ($datos['tecnicos'] as $item)
                                    <option value="{{ $item->TECN_ID }}">{{$item->TECN_ALIAS}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Seleccionar proyecto </label>
                            <select class="form-select" name="PROY_ID" id="PROY_ID" required>
                                <option value="0">Seleccionar</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar actividad: </label>
                            <select class="form-select" name="ACTI_PRO" id="ACTI_PRO" required>
                                @foreach ($datos['actividades'] as $item)
                                    <option value="{{ $item->ID_ACTIVIDAD_PRO }}">{{$item->ACTIVIDAD}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 row">
                        <div class="col-sm-6 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha inicio:  </label>
                                <input type="date"  class="form-control" name="fechaInicioActividad" id="fechaInicioActividad" required/>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha fin:  </label>
                                <input type="date"  class="form-control" name="fechaFinActividad" id="fechaFinActividad" required/>
                                
                            </div>
                        </div>

                    </div>

                    <div hidden class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Notas </label>
                            <textarea class="form-control" id="NOTA_PROG" name="NOTA_PROG" rows="3" ></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardarProgramacion" type="button" onclick="MakeRequestData('{{ route('programacion.guardar') }}', '', true, '', 'POST', 1,'#FormAgregarProgramacion', true)" class="btn btn-primary mx-4">
                    Programar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>