<div class="row">
    <input type="hidden" value="{{$Info->MENU_ID}}" name="Id" id="Id">

    <div class="mb-3 col-lg-6">
        <label class="form-label">Etiqueta</label>
        <input type="text" class="form-control" name="MENU_ETIQUETA" id="MENU_ETIQUETA" value="{{$Info->MENU_ETIQUETA}}" placeholder="Etiqueta" maxlength="50" required autofocus>
    </div>

    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="MENU_TIPO" id="MENU_TIPO" required>
                <option value="0" {{$Info->MENU_TIPO == 0 ? 'selected':''}}>Vista</option>
                <option value="1" {{$Info->MENU_TIPO == 1 ? 'selected':''}}>Pestaña</option>
                <option value="2" {{$Info->MENU_TIPO == 2 ? 'selected':''}}>Modal</option>
            </select>
            {{-- 0. Vista
                1. Pestaña
                2. Modal --}}
        </div>
    </div>

    <div class="mb-3 col-lg-6">
        <label class="form-label">Mostrar separador</label>
        <select class="form-select" name="MENU_BAR" id="MENU_BAR" required>
            <option value="1" {{$Info->MENU_BAR == 1 ? 'selected':''}}>Si</option>
            <option value="0" {{$Info->MENU_BAR == 0 ? 'selected':''}}>No</option>
        </select>
    </div>

    <div class="mb-3 col-lg-6">
        <label class="form-label">Menú padre</label>

        <select class="form-select" name="MENU_PADRE" id="MENU_PADRE" required>
            @foreach ($MenusPadres as $item)
                <option value="{{$item->MENU_ID}}" {{$Info->MENU_PADRE == $item->MENU_ID ? 'selected':''}}>{{$item->MENU_ETIQUETA}}</option>
            @endforeach
        </select>
    </div>
</div>
