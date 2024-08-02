<div class="card shadow">
    <div class="card-body">

        <form id="formNumeroResolucion{{ $evaluacion->EVAL_ID }}" action="" method="post">
            @csrf
            <div class="row p-2">

                <div class="col-12">
                    <h1>Tomar número de resolución</h1>
                    <hr class="bg-danger border-4 border-top border-primary my-0">
                </div>
                <div class="col-12 mt-3">
                    <div class="mb-3">
                        <label class="form-label">Referencia</label>
                        <input type="text" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{old('EVAL_ID', $evaluacion->EVAL_ID ?? '')}}" readonly>
                    </div>
                </div>

                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Tipo de resolución</label>
                        <select name="TIPR_ID" id="TIPR_ID{{ $evaluacion->EVAL_ID }}" class="form-select" required>
                            @foreach($lstRespuestas as $key => $item)
                                <option value="{{ $item->TIPR_ID }}">{{ $item->TIPR_RESPUESTA }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Notas</label>
                        <textarea name="EVAL_NOTA" id="EVAL_NOTA{{ $evaluacion->EVAL_ID }}" class="form-control" rows="3" maxlength="255">{{old('EVAL_NOTA', $evaluacion->EVAL_NOTA ?? '')}}</textarea>
                    </div>
                </div>

                <div class="col-12 mb-3 mt-3">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 d-flex justify-content-center">
                            <h2 id="lblNumeroResolucion" class="px-0 m-0 text-center"> {{ $numeroResolucion }} </h2>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <p class="text-muted px-0 mx-0 mt-0 mb-3">  <small> Número de resolución asignado </small> </p>
                        </div>
                        @if($estadoBoton)
                            <div class="col-6 d-flex justify-content-center">
                                <a
                                onclick="openModal( '{{ route('proyecto-detalle-tab-resolucion-modal-resolucion') }}', 'POST', 'formNumeroResolucion{{ $evaluacion->EVAL_ID }}',
                                'EVAL_ID/getValue', 'TIPR_ID{{ $evaluacion->EVAL_ID }}/getValue', 'EVAL_NOTA{{ $evaluacion->EVAL_ID }}/getValue', 'lblNumeroResolucion{{ $evaluacion->EVAL_ID }}/label',
                                'lblTIPR_RESPUESTA{{ $evaluacion->EVAL_ID }}/label', 'lblEVAL_NOTA{{ $evaluacion->EVAL_ID }}/label','action/guardar' )"
                                href="#" class="btn btn-success" data-bs-dismiss="modal">{{ $nombreBoton }} &nbsp; <i class="text-light fas fa-ticket-alt"></i> </a>
                            </div>
                        @endif
                    </div>
                </div>


                <a href="#" class="btn btn-outline-danger" data-bs-dismiss="modal">Cancelar &nbsp; <i class="text-light fas fa-times"></i> </a>
            </div>
        </form>

    </div>
</div>
