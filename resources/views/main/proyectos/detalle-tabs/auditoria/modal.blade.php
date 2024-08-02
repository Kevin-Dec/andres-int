<x-modal-card>

    @slot('titulo')
        {{$request->Nombre}}
    @endslot


    @slot('body')
        <label class="d-none" id="DocAuditoria">@if($Info->DOCU_ID == 0)
            ¿Estas seguro que quires agregar un nuevo documento?
            @else ¿Estas seguro que quieres modificar el documento? @endif</label>

        <form id="form_DocsAuditoria" method="post" enctype="multipart/form-data" novalidate>
            <div class="row">
                @csrf
                <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $EvalActual->PROY_ID }}">
                <input type="hidden" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $EvalActual->EVAL_ID }}">
                <input type="hidden" class="form-control" name="IdDoc" id="IdDoc" value="{{ $Info->DOCU_ID }}">

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Tipo de documento </label>
                        <select class="form-select" name="TIPD_ID" id="TIPD_ID" required>
                            <option value="" disabled selected>Seleccionar...</option>
                            @foreach ($TiposDoc as $item)
                                <option value="{{ $item->TIPD_ID }}" @if($Info->TIPD_ID == $item->TIPD_ID) selected @endif>{{$item->TIPD_NOMBRE}}</option>
                            @endforeach
                        </select>
                        @error('TIPD_ID')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Notas </label>
                        <textarea class="form-control" name="DOCU_NOTA" id="DOCU_NOTA" cols="4" rows="3" required>{{$Info->DOCU_NOTA}}</textarea>
                        @error('DOCU_NOTA')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Documento adjunto </label>
                        <input type="file" class="form-control" name="DOCU_ADJUNTO" id="DOCU_ADJUNTO">
                        @error('DOCU_ADJUNTO')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>
            </div>
        </form>
    @endslot


    @slot('opciones')
        <button class="btn btn-success mb-2" type="button"
            onclick="MakeRequestData('{{$request->Url}}', '{{$request->Contenedor}}', true, '#modal-used',
             'POST', {{isset($Info->DOCU_ID) ? 3 : 0}}, '#form_DocsAuditoria', true, true)">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-danger mb-2 ms-2" type="button" data-bs-dismiss="modal">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
