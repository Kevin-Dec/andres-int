@php
$isEdit = isset($pregunta_opcion);
@endphp

<form action="@if ($datos['accion'] == 'actualizar') {{ route('preguntas-opcion.actualizar') }} @else {{route('preguntas-opcion.guardar')}} @endif" 
id="form_data" tipo_action="{{$datos['accion']}}" class="form-horizontal" method="POST" novalidate>
    @csrf

    <div>
        <input type="text" class="form-control" name="PREO_ID" id="PREO_ID" value="{{ $isEdit == true ? $pregunta_opcion->PREO_ID : 0 }}" hidden>
        <input type="text" class="form-control" name="PREG_ID" id="PREG_ID" value="{{ $PREG_ID }}" hidden>

        <div class="row">

            <div class="{{ $isEdit == true ? 'col-lg-9 ' : 'col-lg-12' }} ">
                <div class="mb-3">
                    <label class="form-label">Nombre de la opción</label>
                    <input type="text" class="form-control" name="OPCI_NOMBRE" id="OPCI_NOMBRE" value="{{old('OPCI_NOMBRE', $pregunta_opcion->OPCI_NOMBRE ?? '')}}" placeholder="Nombre de la opción" maxlength="100"
                    required>
                    @error('OPCI_NOMBRE')
                    <br><small>El precio inicial es requerido</small>
                    @enderror
                </div>
            </div>

            <div class="col-lg-3 {{ $isEdit == true ? '' : 'd-none' }} ">
                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="PREO_ACTIVO" id="PREO_ACTIVO" required>
                        <option value="1" {{old('PREO_ACTIVO', !empty($pregunta_opcion->PREO_ACTIVO) && $pregunta_opcion->PREO_ACTIVO == 1 ? 'selected' : '')}}>Activo</option>
                        <option value="0" {{old('PREO_ACTIVO', !empty($pregunta_opcion->PREO_ACTIVO) && $pregunta_opcion->PREO_ACTIVO == 0 ? 'selected' : '')}}>Inactivo</option>
                    </select>
                </div>
            </div>
        </div>


    </div>
    <div class="d-flex flex-row-reverse">
        <a onclick="abrirModal('{{route('preguntas.configuracion', $PREG_ID )}}')" class="btn btn-danger">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
        <a id="guardar" type="button" onclick="gurdar_data()" class="btn btn-primary mx-4">@if ($datos['accion'] == 'actualizar')
            {{__('Editar')}}
            @else
            {{__('Guardar')}}
            @endif
            &nbsp;
            <i class="text-light fas fa-save"></i>
        </a>
    </div>
</form>
</div>

