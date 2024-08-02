@php
$isEdit = isset($pregunta);
@endphp
<x-modal-card>

    @slot('titulo')
        Información del registro
    @endslot

    @slot('body')

        <form
            id="form_data" tipo_action="{{ $datos['accion'] }}" class="form-horizontal m-3" method="POST" novalidate>
            @csrf

            <div>
                <input type="text" class="form-control" name="PREG_ID" id="PREG_ID"
                    value="{{ $isEdit == true && $pregunta->PREG_ID > 0 ? $pregunta->PREG_ID : 0 }}" hidden>

                <input type="text" class="form-control" name="PRED_ID" id="PRED_ID" value="{{ $PRED_ID ?? 0 }}" hidden>
                <input type="text" class="form-control" name="PREOPC_ID" id="PREOPC_ID" value="{{ $datos['opcion'] }}"
                    hidden>


                <div class="row">

                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Pregunta</label>
                            <textarea name="PREG_NOMBRE" id="PREG_NOMBRE" required class="form-control" rows="3"
                            maxlength="255">{{ $pregunta->PREG_NOMBRE }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Sección del formulario</label>
                            <select class="form-select" name="SECF_ID" id="SECF_ID" required>

                                @foreach ($lstSeccionFormulario as $item)
                                    <option value="{{ $item->SECF_ID }}"
                                        {{ $pregunta->SECF_ID == $item->SECF_ID ? 'selected' : '' }}>
                                        {{ $item->SECF_NOMBRE }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Sector</label>
                            <select class="form-select" name="SECT_ID" id="SECT_ID" required>
                                @foreach ($lstSector as $item)
                                    <option value="{{ $item->SECT_ID }}"
                                        {{  $pregunta->SECT_ID == $item->SECT_ID ? 'selected' : '' }}>
                                        {{ $item->SECT_NOMBRE }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Tipo de entrada</label>
                            <select class="form-select" name="TIPE_ID" id="TIPE_ID" required>
                                @foreach ($lstTipoEntrada as $item)
                                    <option value="{{ $item->TIPE_ID }}"
                                        {{ $pregunta->TIPE_ID == $item->TIPE_ID ? 'selected' : '' }}>
                                        {{ $item->TIPE_ENTRADA }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Longitud</label>
                            <input type="text" class="form-control" name="PREG_LONGITUD" id="PREG_LONGITUD"
                                value="{{ $pregunta->PREG_LONGITUD }}"
                                placeholder="Valor incial" maxlength="6" required>
                        </div>
                    </div>

                    <input type="hidden" name="contendedor" value="{{$request->contenedor}}" class="d-none">


                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label">Categoriza</label>
                            <select class="form-select" name="CATE_ID" id="CATE_ID" required>
                                <option value="1"
                                    {{  $pregunta->CATE_ID == 1 ? 'selected' : '' }}>
                                    Si</option>
                                <option value="0"
                                    {{  $pregunta->CATE_ID == 0 ? 'selected' : '' }}>
                                    No</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" class="form-control" name="PREG_ORDEN" id="PREG_ORDEN" required
                                value="{{  $pregunta->PREG_ORDEN  }}" placeholder="Valor incial"
                                maxlength="10">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="PREG_ACTIVO" id="PREG_ACTIVO" required>
                                <option value="1"
                                    {{  $pregunta->PREG_ACTIVO == 1 ? 'selected' : '' }}>
                                    Activo</option>
                                <option value="0"
                                    {{  $pregunta->PREG_ACTIVO == 0 ? 'selected' : '' }}>
                                    Inactivo</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Pregunta de ayuda</label>
                            <textarea name="PREG_AYUDA" id="PREG_AYUDA" class="form-control" rows="3" maxlength="255"
                            required>{{ $pregunta->PREG_AYUDA }}</textarea>
                        </div>
                    </div>

                </div>
            </div>
        </form>

    @endslot


    @slot('opciones')
        @if ($pregunta->PREG_ID > 0)
            <a onclick="MakeRequestData('{{ route('preguntas.detalle', $pregunta->PREG_ID) }}', '#modal-content', true)" class="btn btn-danger">Cancel
                &nbsp; <i class="text-light fas fa-times"></i> </a>
        @else
            <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancelar &nbsp; <i
                    class="text-light fas fa-times"></i> </a>
        @endif

        <a id="guardar" type="button" onclick="
        MakeRequestData('{{ route('preguntas.actualizar') }}', '{{ $request->contenedor }}', true, '#modal-used', 'POST',
            {{ $isEdit ? 3 : 6 }}, '#form_data', true, true)" class="btn btn-primary ms-2">
            <i class="text-light fas fa-save"></i> &nbsp; Guardar
        </a>
    @endslot

</x-modal-card>
