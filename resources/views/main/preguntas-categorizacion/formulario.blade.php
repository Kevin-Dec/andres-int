@php
$isEdit = isset($pregunta_categorizacion);
@endphp

<form action="@if ($datos['accion'] == 'actualizar') {{ route('preguntas-categorizacion.actualizar') }} @else {{route('preguntas-categorizacion.guardar')}} @endif" id="form_data" tipo_action="{{$datos['accion']}}" class="form-horizontal" method="POST"
novalidate>
    @csrf

    <div>
        <input type="text" class="form-control" name="PREG_ID" id="PREG_ID" value="{{ $PREG_ID }}" hidden>
        <input type="text" class="form-control" name="SECT_ID" id="SECT_ID" value="{{ $SECT_ID }}" hidden>
        <input type="text" class="form-control" name="PREC_ID" id="PREC_ID" value="{{ $isEdit == true ? $pregunta_categorizacion->PREC_ID : 0 }}" hidden>

        <div class="row">
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label">Categorización</label>
                    <select class="form-select" name="CATE_ID" id="CATE_ID" required>
                        @foreach ($lstCategorizacion as $item)
                        <option value="{{$item->CATE_ID}}" {{old('CATE_ID', !empty($pregunta_categorizacion->CATE_ID) && $pregunta_categorizacion->CATE_ID == $item->CATE_ID ? 'selected':'')}}>{{$item->CATE_NOMBRE}}</option>
                        @endforeach
                    </select>
                    
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label">Pregunta Opción</label>
                    <select class="form-select" name="PREO_ID" id="PREO_ID">
                        <option value="0" selected> 0 </option>
                    </select>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label">Valor inicial</label>
                    <input type="text" class="form-control" name="PREC_VI" id="PREC_VI" value="{{old('PREC_VI', $pregunta_categorizacion->PREC_VI ?? '')}}" placeholder="Valor incial" maxlength="50" >
                    @error('PREC_VI')
                        <br><small>El precio inicial es requerido</small>
                    @enderror
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label">Valor final</label>
                    <input type="text" class="form-control" name="PREC_VF" id="PREC_VF" value="{{old('PREC_VF', $pregunta_categorizacion->PREC_VF ?? '')}}" pattern="^[0-9]*" placeholder="Valor final" maxlength="50" required autofocus>
                    @error('PREC_VF')
                        <br><small>El precio inicial es requerido</small>
                    @enderror
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label">Ponderación</label> 
                    <select class="form-select" name="PREC_PONDERACION" id="PREC_PONDERACION" required>
                        <option value="1" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 1 ? 'selected' : '')}}>1</option>
                        <option value="2" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 2 ? 'selected' : '')}}>2</option>
                        <option value="3" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 3 ? 'selected' : '')}}>3</option>
                        <option value="4" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 4 ? 'selected' : '')}}>4</option>
                        <option value="6" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 6 ? 'selected' : '')}}>6</option>
                        <option value="9" {{old('PREC_PONDERACION', !empty($pregunta_categorizacion->PREC_PONDERACION) && $pregunta_categorizacion->PREC_PONDERACION == 9 ? 'selected' : '')}}>9</option>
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
