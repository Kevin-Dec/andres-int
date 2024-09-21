
<div class="row">

    <input type="hidden" value="{{$request->Id}}" name="Id", id="Id"/>

    <div class="col-12">
        <div class="mb-3">
            <label class="form-label">Nombre de usuario</label>
            <input type="text" class="form-control" name="Nombre" id="Nombre" value="{{$Info->USUA_NOMBRE}}" placeholder="Nombre de usuario..." maxlength="100" required>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="Correo" id="Correo" value="{{$Info->USUA_LOGIN}}" placeholder="Correo del usuario..." maxlength="255" required>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Unidad</label>
            <select class="form-control" required name="Unidad" id="Unidad">
                @foreach($Unidades as $item)
                    <option value="{{$item->UNID_ID}}" @if($item->UNID_ID == $Info->UNID_ID) selected @endif>{{$item->UNID_NOMBRE}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Oficina</label>
            <select class="form-control" required name="Unidad" id="Unidad">
                @foreach($Oficinas as $item)
                    <option value="{{$item->OFIC_ID}}" @if($item->OFIC_ID == $Info->OFIC_ID) selected @endif>{{$item->OFIC_NOMBRE}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Rol</label>
            <select class="form-control" required name="Rol" id="Rol">
                @foreach($Roles as $Rol)
                    <option value="{{$Rol->ROL_ID}}" @if($Rol->ROL_ID == $Info->ROL_ID) selected @endif>{{$Rol->ROL_NOMBRE}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="Activo" id="Activo" required>
                <option value="1" {{$Info->USUA_ESTADO === 1 ? 'selected':''}}>Activo</option>
                <option value="0" {{$Info->USUA_ESTADO === 0 ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Tipo de firma electrónica</label>
            <select class="form-select" name="firmaElectronica" id="firmaElectronica" required>
                <option value="2" {{ is_null($Info->TIPO_FIRMA) ? 'selected' : '' }}>Sin firma</option>
                <option value="1" {{$Info->TIPO_FIRMA === 1 ? 'selected':''}}>Certificada</option>
                <option value="0" {{$Info->TIPO_FIRMA === 0 ? 'selected':''}}>Simple</option>
            </select>
        </div>
    </div>
</div>

<script>
    bootstrapValidate('#Correo', 'email: El correo ingresado no es valido');
</script>
