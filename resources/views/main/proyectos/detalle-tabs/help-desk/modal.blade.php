
<x-modal-card>
    @slot('titulo')
        Formulario de registro
    @endslot


    @slot('body')

        <form id="form_AddHelpDesk" method="post" class="Validar" novalidate>
            <div class="row">
                @csrf
                <input type="hidden" class="form-control" name="PRHD_ID" id="PRHD_ID" value="{{$InfoItem->PRHD_ID}}">
                <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $EvalActual->PROY_ID }}">

                <div class="col-sm-12 col-md-6">
                    <div class="mb-3">
                        <label class="form-label"> Teléfono </label>
                        <input type="number" class="form-control" name="PRHD_TELEFONO" id="PRHD_TELEFONO" value="{{$InfoItem->PRHD_TELEFONO}}" required>
                        @error('PRHD_TELEFONO')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 col-md-6">
                    <div class="mb-3">
                        <label class="form-label"> Correo electrónico </label>
                        <input type="email" class="form-control" name="PRHD_EMAIL" id="PRHD_EMAIL" value="{{$InfoItem->PRHD_EMAIL}}" required>
                        @error('PRHD_EMAIL')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Notas </label>
                        <textarea class="form-control" name="PRHD_NOTA" id="PRHD_NOTA" cols="4" rows="3" required>{{$InfoItem->PRHD_NOTA}}</textarea>
                        @error('PRHD_NOTA')
                        <br><small>El técnico a asignar es requerido</small>
                        @enderror
                    </div>
                </div>
            </div>
        </form>
    @endslot


    @slot('opciones')
        <button onclick="MakeRequestData('{{ route('proyecto-help-desk.guardar') }}', '{{$request->Contenedor}}', true, '#modal-used', 'POST',
        @if($request->Total > 0) 3 @else 0 @endif, '#form_AddHelpDesk', true, true)"
                class="btn btn-success mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseAddHelpDesk" aria-expanded="false" aria-controls="collapseAddHelpDesk">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-danger mb-2 ms-2" type="button" data-bs-dismiss="modal" >
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>

            <script>
                bootstrapValidate('#PRHD_EMAIL', 'email: El correo ingresado no es valido.');
                bootstrapValidate('#PRHD_NOTA', 'required: La nota no puede quedar vacia');
            </script>
