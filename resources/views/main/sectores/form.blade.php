<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Sector general</label>
        @if ($Info->SECT_PADRE >= $Info->SECT_ID)
            <select class="form-select" name="general" id="general">
                @foreach ($SectoresPadres as $item)
                    <option value="{{$item->SECT_NOMBREGENERAL}}" {{$Info->SECT_PADRE == $item->SECT_ID ? 'selected':''}}>{{$item->SECT_NOMBRE}}</option>
                @endforeach
            </select>
        @else
            <select class="form-select" name="general" id="general" required>
                @foreach ($SectoresPadres as $item)
                    <option value="{{$item->SECT_NOMBREGENERAL}}" {{$Info->SECT_PADRE == $item->SECT_ID ? 'selected':''}}>{{$item->SECT_NOMBRE}}</option>
                @endforeach
            </select>
        @endif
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
        <label class="form-label">Código padre</label>
        @if ($Info->SECT_PADRE >= $Info->SECT_ID)
            <select class="form-select" name="padre" id="padre" required>
                @foreach ($SectoresPadres as $item)
                    <option value="{{$Info->SECT_PADRE}}" {{$Info->SECT_PADRE == $item->SECT_ID ? 'selected':''}}>{{$item->SECT_NOMBRE}}</option>
                @endforeach
            </select>
        @else
            <select class="form-select" name="padre" id="padre" required>
                @foreach ($SectoresPadres as $item)
                    <option value="{{$Info->SECT_PADRE}}" {{$Info->SECT_PADRE == $item->SECT_ID ? 'selected':''}}>{{$item->SECT_NOMBRE}}</option>
                @endforeach
            </select>
        @endif
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Nivel</label>
            <select class="form-select" name="Visible" id="Visible" required>
                <option value="2" {{ $Info->SECT_NIVEL == 2 ? 'selected':'' }}>Nivel 2</option>
                <option value="3" {{ $Info->SECT_NIVEL == 3 ? 'selected':'' }}>Nivel 3</option>
                <option value="4" {{ $Info->SECT_NIVEL == 4 ? 'selected':'' }}>Nivel 4</option>
            </select>
        </div>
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
