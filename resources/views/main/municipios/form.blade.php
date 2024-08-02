<div class="row">
    <input type="hidden" value="{{ $request->Id }}" name="Id" id="Id" />
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="MUNI_NOMBRE" id="MUNI_NOMBRE"
                value="{{ $Info->MUNI_NOMBRE }}" placeholder="Nombre del municipio..." maxlength="50" required
                autofocus>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Departamento</label>
            <select class="form-select" name="DEPA_ID" id="DEPA_ID" required>
                @foreach ($departamentos as $departamento)
                    <option value="{{ $departamento->DEPA_ID }}"
                        {{ $Info->DEPA_ID == $departamento->DEPA_ID ? 'selected' : '' }}>{{ $departamento->DEPA_NOMBRE }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="MUNI_ESTADO" id="MUNI_ESTADO" required>
                <option value="1" {{ $Info->MUNI_ESTADO == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $Info->MUNI_ESTADO == 2 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
