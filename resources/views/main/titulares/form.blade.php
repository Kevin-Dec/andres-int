<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" class="form-control" name="PERF_NOMBRE" id="PERF_NOMBRE" value="{{old('PERF_NOMBRE', $datos['info']->PERF_NOMBRE ?? '')}}" placeholder="Nombre del perfil..." maxlength="50" required autofocus>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Administrador</label>
            <select class="form-select" name="PERF_ADMIN" id="PERF_ADMIN" required>
                <option value="1" {{old('PERF_ADMIN', !empty($datos['info']->PERF_ADMIN) && $datos['info']->PERF_ADMIN == 1 ? '':'selected')}}>SI</option>
                <option value="0" {{old('PERF_ADMIN', !empty($datos['info']->PERF_ADMIN) && $datos['info']->PERF_ADMIN == 0 ? '':'selected')}}>NO</option>
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="PERF_ESTADO" id="PERF_ESTADO" required>
                <option value="1" {{old('PERF_ESTADO', !empty($datos['info']->PERF_ESTADO) && $datos['info']->PERF_ESTADO == 1 ? '':'selected')}}>Activo</option>
                <option value="0" {{old('PERF_ESTADO', !empty($datos['info']->PERF_ESTADO) && $datos['info']->PERF_ESTADO == 0 ? '':'selected')}}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
