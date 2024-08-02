<div class="row">
    <input type="hidden" value="{{$request->Id}}" name="Id", id="Id"/>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="GRUE_NOMBRE" id="GRUE_NOMBRE" value="{{$Info->GRUE_NOMBRE}}" placeholder="Nombre del grupo..." maxlength="50" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="GRUE_ACTIVO" id="GRUE_ACTIVO" required>
                <option value="1" {{$Info->GRUE_ACTIVO == 1 ? 'selected':''}}>Activo</option>
                <option value="0" {{$Info->GRUE_ACTIVO == 0 ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>
<div>

           
<script>
    bootstrapValidate('#GRUE_NOMBRE', 'required: El nombre es necesario');    
    bootstrapValidate('#GRUE_ACTIVO', 'required: La estado es requerido');
</script>