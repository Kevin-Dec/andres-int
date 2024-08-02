<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" class="form-control" name="NombrePerfil" id="NombrePerfil" value="{{$Info->ROL_NOMBRE}}" placeholder="Nombre del perfil..." maxlength="50" required autofocus required>
</div>
<div class="row">
    <input type="hidden" value="{{$Info->ROL_ID}}" name="Id" id="Id"/>
    <div class="col-lg-6">

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="Visible" id="Visible" required>
                <option value="1" {{$Info->ROL_VISIBLE == 1 ? 'selected':''}}>Activo</option>
                <option value="0" {{$Info->ROL_VISIBLE == 0 ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>
    <div class="col-lg-6">        
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="Tipo" id="Tipo" required>
                <option value="P" {{$Info->ROL_TIPO == 'P' ? 'selected':''}}>EXTERNO</option>
                <option value="I" {{$Info->ROL_TIPO == 'I' ? 'selected':''}}>Interno</option>
            </select>
        </div>
    </div>
</div>
