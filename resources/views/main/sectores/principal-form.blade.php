<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Sector general</label>
        <select class="form-select" name="general" id="general" required>
            @foreach ($data_req as $item)
                <option value="{{$item->SECT_NOMBREGENERAL}}">{{$item->SECT_NOMBREGENERAL}}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Código</label>
        <input type="text" class="form-control" name="codigo" id="codigo" value="{{ $Info->SECT_CODIGO }}" placeholder="Código del sector..." maxlength="50" required autofocus>
    </div>
    <input type="hidden" value="{{$Info->SECT_ID}}" name="Id" id="Id"/>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Sector</label>
        <input type="text" class="form-control" name="nombre" id="nombre" value="{{ $Info->SECT_NOMBRE }}" placeholder="Nombre del sector..." maxlength="50" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nivel</label>
        <input type="text" class="form-control" name="nivel" id="nivel" value="1" placeholder="Nivel 1" maxlength="50" readonly>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select class="form-select" name="categoria" id="categoria" required>
                @foreach ($categorias as $item)
                    <option value="{{ $item->CATE_ID }}" {{ $Info->CATE_ID == $item->CATE_ID ? 'selected' : '' }} > {{$item->CATE_NOMBRE}} </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado" id="estado" required>
                <option value="1" {{$Info->SECT_VISIBLE == 1 ? 'selected':''}}>Activo</option>
                <option value="0" {{$Info->SECT_VISIBLE == 0 ? 'selected':''}}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
