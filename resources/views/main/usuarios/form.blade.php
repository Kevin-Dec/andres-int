
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label class="form-label">Nombre de usuario</label>
            <input type="text" class="form-control" name="USUA_LOGIN" id="USUA_LOGIN" value="{{old('USUA_LOGIN', $datos['info']->USUA_LOGIN ?? '')}}" placeholder="Nombre de usuario..." maxlength="100" required autofocus>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Clave</label>
            <input type="password" class="form-control" name="USUA_PASS" id="USUA_PASS" value="{{old('USUA_PASS', $datos['info']->USUA_PASS ?? '')}}" placeholder="Clave de usuario..." maxlength="150" required>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Confirmar clave</label>
            <input type="password" class="form-control" name="USUA_PASS2" id="USUA_PASS2" value="{{old('USUA_PASS2', $datos['info']->USUA_PASS2 ?? '')}}" placeholder="Confirmar clave..." maxlength="150" required>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="USUA_EMAIL" id="USUA_EMAIL" value="{{old('USUA_EMAIL', $datos['info']->USUA_EMAIL ?? '')}}" placeholder="Correo del usuario..." maxlength="255" required>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Perfil</label>
            <select class="form-select" name="PERF_ID" id="USUA_EMAIL" required>
                @foreach ($perfiles as $perfil)
                    <option value="{{$perfil->PERF_ID}}" {{old('PERF_ID', !empty($datos['info']->PERF_ID) && $datos['info']->PERF_ID == $perfil->PERF_ID ? 'selected':'')}}>{{$perfil->PERF_NOMBRE}}</option>    
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="USUA_ESTADO" id="USUA_ESTADO" required>
                <option value="1" {{old('USUA_ESTADO', !empty($datos['info']->USUA_ESTADO) && $datos['info']->USUA_ESTADO == 1 ? '':'selected')}}>Activo</option>
                <option value="0" {{old('USUA_ESTADO', !empty($datos['info']->USUA_ESTADO) && $datos['info']->USUA_ESTADO == 0 ? '':'selected')}}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
