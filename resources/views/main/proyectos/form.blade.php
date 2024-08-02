<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="PROY_NOMBRE" id="PROY_NOMBRE" value="{{old('PROY_NOMBRE', $datos['info']->PROY_NOMBRE ?? '')}}" placeholder="Nombre del proyecto..." maxlength="30" required autofocus>
    </div>
<div>