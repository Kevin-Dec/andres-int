<div class="row">
    <input type="hidden" name="Id" id="Id" value="{{ $Info->FORC_ID }}">
    <div class="mb-3 col-12">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="FORC_NOMBRE" id="FORC_NOMBRE" value="{{ $Info->FORC_NOMBRE }}"
            placeholder="Nombre de la plantilla de correo..." maxlength="100" required autofocus>
    </div>
    <div class="mb-3 col-12">
        <label class="form-label">Asunto</label>
        <input type="text" class="form-control" name="FORC_ASUNTO" id="FORC_ASUNTO" value="{{ $Info->FORC_ASUNTO }}"
            placeholder="Asunto..." maxlength="300" required>
    </div>
    <div class="mb-3 col-12">
        <label> Plantilla en HTML </label>
        <textarea class="form-control" id="FORC_FORMATO" name="FORC_FORMATO" required>{{ $Info->FORC_FORMATO }}</textarea>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="FORC_ACTIVO" id="FORC_ACTIVO" required>
                <option value="1" {{ $Info->FORC_ACTIVO == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $Info->FORC_ACTIVO == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>
    </div>
</div>
        <script>
            CKEDITOR.replace('FORC_FORMATO');
            var t = document.form - editor.FORC_FORMATO.value;
            CKEDITOR.instances.FORC_FORMATO.setData();
        </script>
