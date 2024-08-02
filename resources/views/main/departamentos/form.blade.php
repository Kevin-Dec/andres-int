
<div class="row">
    <input type="hidden" value="{{$request->Id}}" name="Id" id="Id"/>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="DEPA_NOMBRE" id="DEPA_NOMBRE" value="{{$Info->DEPA_NOMBRE}}" placeholder="Nombre del departamento..." maxlength="50" required autofocus>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">País</label>
            <select class="form-select" name="PAIS_ID" id="PAIS_ID" required>
                @foreach ($paises as $pais)
                    <option value="{{$pais->PAIS_ID}}" {{$Info->PAIS_ID == $pais->PAIS_ID ? 'selected':''}}>{{$pais->PAIS_NOMBRE}}</option>    
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Región</label>
            <select class="form-select" name="DEPA_REGION" id="DEPA_REGION" required>
                {{-- <option value="1" {{old('DEPA_REGION', !empty($datos['info']->DEPA_REGION) && $datos['info']->DEPA_REGION == 1 ? 'selected':'')}}>Region 1</option>
                <option value="2" {{old('DEPA_REGION', !empty($datos['info']->DEPA_REGION) && $datos['info']->DEPA_REGION == 2 ? 'selected':'')}}>Region 2</option>
                <option value="3" {{old('DEPA_REGION', !empty($datos['info']->DEPA_REGION) && $datos['info']->DEPA_REGION == 3 ? 'selected':'')}}>Region 3</option> --}}
                <option value="1" {{$Info->DEPA_REGION == 1 ? 'selected':''}}>Region 1</option>
                <option value="2" {{$Info->DEPA_REGION == 2 ? 'selected':''}}>Region 2</option>
                <option value="3" {{$Info->DEPA_REGION == 3 ? 'selected':''}}>Region 3</option>
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="DEPA_ESTADO" id="DEPA_ESTADO" required>
                <option value="1" {{$Info->DEPA_ESTADO == 1 ? 'selected':''}}>Activo</option>
                <option value="0" {{$Info->DEPA_ESTADO == 0 ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
