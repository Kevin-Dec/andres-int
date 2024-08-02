<div class="row">
    <input type="hidden" value="{{$request->Id}}" name="Id" id="Id"/>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="SECF_NOMBRE" id="SECF_NOMBRE" value="{{$Info->SECF_NOMBRE}}" placeholder="Nombre de la sección..." maxlength="30" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Orden</label>
        <input type="number" class="form-control" name="SECF_ORDEN" id="SECF_ORDEN" value="{{$Info->SECF_ORDEN}}" placeholder="Orden de la sección..." min="1" maxlength="2"
        required>
    </div>
<div>