<div class="row">
    <div class="mb-3 col-12">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="TITE_NOMBRE" id="TITE_NOMBRE" value="{{old('TITE_NOMBRE', $datos['info']->TITE_NOMBRE ?? '')}}" placeholder="Nombre de estado del titular..." maxlength="100" required autofocus>
    </div>
<div>