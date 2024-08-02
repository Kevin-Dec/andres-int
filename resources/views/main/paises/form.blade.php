<div class="row">
    <input type="hidden" value="{{ $request->Id }}" name="Id", id="Id" />
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="PAIS_NOMBRE" id="PAIS_NOMBRE" value="{{ $Info->PAIS_NOMBRE }}"
            placeholder="Nombre del país..." maxlength="30" required autofocus />
    </div>

    <div class="mb-3 col-lg-6">
        <label class="form-label">Abreviatura</label>
        <input type="text" class="form-control" name="PAIS_ABREV" id="PAIS_ABREV" value="{{ $Info->PAIS_ABREV }}"
            placeholder="abreviatura del país..." maxlength="5" />
    </div>

    <div class="mb-3 col-lg-6">
        <label class="form-label">Código de área</label>
        <input type="text" class="form-control" name="PAIS_CODAREA" id="PAIS_CODAREA"
            value="{{ $Info->PAIS_CODAREA }}" placeholder="Codigo de área del país..." maxlength="5" />
    </div>

    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="PAIS_ESTADO" id="PAIS_ESTADO" required>
                <option value="1" {{ $Info->PAIS_ESTADO == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $Info->PAIS_ESTADO == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
