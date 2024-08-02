<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="RECU_NOMBRE" id="RECU_NOMBRE" value="{{old('RECU_NOMBRE', $datos['info']->RECU_NOMBRE ?? '')}}" placeholder="Nombre del recurso..." maxlength="30" required autofocus>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Módulo</label>
            <select class="form-select" name="MODU_ID" id="MODU_ID" required>
                @foreach ($modulos as $modulo)
                    <option value="{{$modulo->MODU_ID}}" {{old('MODU_ID', !empty($datos['info']->MODU_ID) && $datos['info']->MODU_ID == $modulo->MODU_ID ? 'selected':'')}}>{{$modulo->MODU_NOMBRE}}</option>    
                @endforeach
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Modelo</label>
        <input type="text" class="form-control" name="RECU_MODELO" id="RECU_MODELO" value="{{old('RECU_MODELO', $datos['info']->RECU_MODELO ?? '')}}" placeholder="Modelo del recurso..." maxlength="50">
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">URL</label>
        <input type="text" class="form-control" name="RECU_URL" id="RECU_URL" value="{{old('RECU_URL', $datos['info']->RECU_URL ?? '')}}" placeholder="Url del recurso..." maxlength="50">
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="RECU_TIPO" id="RECU_TIPO" required>
                <option value="1" {{old('RECU_TIPO', !empty($datos['info']->RECU_TIPO) && $datos['info']->RECU_TIPO == 1 ? '':'selected')}}>Interno</option>
                <option value="0" {{old('RECU_TIPO', !empty($datos['info']->RECU_TIPO) && $datos['info']->RECU_TIPO == 0 ? '':'selected')}}>Pantalla</option>
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Ubicación</label>
            <select class="form-select" name="RECU_UBICACION" id="RECU_UBICACION" required>
                <option value="1" {{old('RECU_UBICACION', !empty($datos['info']->RECU_UBICACION) && $datos['info']->RECU_UBICACION == 1 ? '':'selected')}}>Administrador</option>
                <option value="0" {{old('RECU_UBICACION', !empty($datos['info']->RECU_UBICACION) && $datos['info']->RECU_UBICACION == 0 ? '':'selected')}}>Publico</option>
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            @if ($datos['info']->RECU_ACTIVO == 1 && !empty($datos['info']->RECU_ACTIVO))
                <h5>VALOR ES 1</h5>
            @else
                <h5>VALOR ES 0</h5>
            @endif
            <select class="form-select" name="RECU_ACTIVO" id="RECU_ACTIVO" required>
                <option value="1" {{old('RECU_ACTIVO', !empty($datos['info']->RECU_ACTIVO) && $datos['info']->RECU_ACTIVO) ? 'selected':''}}>Activo</option>
                <option value="0" {{old('RECU_ACTIVO', !empty($datos['info']->RECU_ACTIVO) && $datos['info']->RECU_ACTIVO) ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>
<div>