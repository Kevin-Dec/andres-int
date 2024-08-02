<div class="row">
    <input type="hidden" value="{{$request->Id}}" name="Id", id="Id"/>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="TIPT_NOMBRE" id="TIPT_NOMBRE" value="{{$Info->TIPT_NOMBRE}}" placeholder="Nombre..." maxlength="100" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Tipo de titular</label>
        <input type="text" class="form-control" name="TIPT_TIPO" id="TIPT_TIPO" value="{{$Info->TIPT_TIPO}}" placeholder="Tipo..." maxlength="1">
    </div>
</div>
