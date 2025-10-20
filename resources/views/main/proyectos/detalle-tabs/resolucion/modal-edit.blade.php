<x-modal-card>

    @slot('titulo')
        Modificación de resolución
    @endslot

    @slot('body')

        <form id="FormEditResolucion">
            <div class="row px-0 ">

                {{-- Alerta  --}}
                <div class="alert alert-success" role="alert">
                    <div class="row" >
                        <div class="col-3">
                            <div class="row">

                                <div class="input-group mb-3">
                                    <p class="mr-2">Cerrar elaboración </p>
                                    <div class="input-group-prepend ml-2">
                                        <div class="input-group-text">
                                            @if ($info->EVAL_ELABORADO == 0)
                                                <input type="checkbox" name="checkAprobado"
                                                    >
                                            @else
                                                <input type="checkbox" name="checkAprobado"
                                                    checked disabled>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-9">
                            <label for="">Al cerrar la elaboración del documento,
                                automaticamente se envia un correo electronico para la
                                aprobación y posterior, el envio del documento al
                                titular por medio de la plataforma ambiental.</label>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info" role="alert">
                    <div class="row">
                        <div class="col-3">
                            <div class="row">

                                <div class="input-group mb-3">
                                    <p class="mr-2">Firma electrónica &nbsp</p>
                                    <div class="input-group-prepend ml-2">
                                        <div class="input-group-text">
                                            @if ($info->FIRMA_ELECTRONICA == 0)
                                                <input type="checkbox" name="checkFirmaElectronica"
                                                    >
                                            @else
                                                <input type="checkbox" name="checkFirmaElectronica"
                                                    checked disabled>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-9">
                            <label for="">DOCUMENTO FIRMADO ELECTRONICAMENTE (FEC)</label>
                            <label for="">Marcar esta opción si el documento contiene firma electrónica</label>
                        </div>
                    </div>
                </div>

                @csrf
                <input type="hidden" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $info->EVAL_ID }}">

                <div class="col-12 px-0">
                    <div class="card p-3">
                        <div class="row">
                            {{-- <h2>Solicitud de fianza</h2>
                                <hr class="bg-secundary shadow border-1 border-top border-secundary my-0"> --}}
                            <div class="col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"> N° resolución
                                    </label>
                                    <input type="number" name="EVAL_NUMEROAPROBACION" id="EVAL_NUMEROAPROBACION"
                                        class="form-control"
                                        value="{{ old('EVAL_NUMEROAPROBACION', $info->EVAL_NUMEROAPROBACION ?? '') }}"
                                        min="0" step="1">
                                    @error('EVAL_NUMEROAPROBACION')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"> Año </label>
                                    <input type="number" name="EVAL_ANIOAPROB" id="EVAL_ANIOAPROB" class="form-control"
                                        value="{{ $info->EVAL_ANIOAPROB ?? '' }}" min="0" step="1">
                                    @error('EVAL_ANIOAPROB')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Tipo de
                                        resolución</label>
                                    <select name="TIPR_ID" id="TIPR_ID{{ $info->EVAL_ID }}" class="form-select" required>
                                        @foreach ($TiposRespuesta as $item)
                                            @if ($item->id == $info->TIPR_ID)
                                                 <option selected value="{{$item->id}}">{{$item->titulo}}</option>
                                            @else
                                                 <option value="{{$item->id}}">{{$item->titulo}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('TIPR_ID{{ $info->EVAL_ID }}')
                                        <br><small>El tipo de respuesta es requerido</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label"> Notas </label>
                                    <textarea class="form-control" name="EVAL_NOTA" id="EVAL_NOTA" cols="4" rows="2">{{ $info->EVAL_NOTA }}</textarea>
                                    @error('EVAL_NOTA')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"> Tipo de liberación de
                                        fianza </label>
                                    <select name="EVAL_TIPOLIBERACIONFIANZA" id="EVAL_TIPOLIBERACIONFIANZA"
                                        class="form-select" required>
                                        <option value="">Seleccione una opción</option>
                                        <option value="NO APLICA"
                                            {{ old('EVAL_TIPOLIBERACIONFIANZA', !empty($info->EVAL_TIPOLIBERACIONFIANZA) && $info->EVAL_TIPOLIBERACIONFIANZA == 'NO APLICA' ? 'selected' : '') }}>
                                            No aplica</option>
                                        <option value="TOTAL"
                                            {{ old('EVAL_TIPOLIBERACIONFIANZA', !empty($info->EVAL_TIPOLIBERACIONFIANZA) && $info->EVAL_TIPOLIBERACIONFIANZA == 'TOTAL' ? 'selected' : '') }}>
                                            Total</option>
                                        <option value="PARCIAL"
                                            {{ old('EVAL_TIPOLIBERACIONFIANZA', !empty($info->EVAL_TIPOLIBERACIONFIANZA) && $info->EVAL_TIPOLIBERACIONFIANZA == 'PARCIAL' ? 'selected' : '') }}>
                                            Parcial</option>

                                    </select>
                                    @error('SOLF_MONTO')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label"> Monto de fianza a
                                        liberar </label>
                                    <input type="number" name="EVAL_MONTOFIANZALIBERACION" id="EVAL_MONTOFIANZALIBERACION"
                                        class="form-control"
                                        value="{{ old('EVAL_MONTOFIANZALIBERACION', $info->EVAL_MONTOFIANZALIBERACION ?? '') }}"
                                        min="0" placeholder="$0.00" step=".01">
                                    @error('EVAL_MONTOFIANZALIBERACION')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label"> Archivo actual
                                    </label>
                                    <label class="form-label">
                                        @if (isset($info->EVAL_RESPUESTAADJUNTO))
                                            {{ $info->EVAL_RESPUESTAADJUNTO }}
                                        @else
                                            -
                                        @endif
                                    </label>
                                    @error('EVAL_RESPUESTAADJUNTO')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label"> Documento Adjunto
                                    </label>
                                    <input type="file" class="form-control" name="DOCU_ADJUNTO" id="DOCU_ADJUNTO">
                                    @error('SOLF_PLAZO')
                                        <br><small>El técnico a asignar es requerido</small>
                                    @enderror
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </form>

    @endslot

    @slot('opciones')

        <button class="btn btn-success mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseAddDocSalida"
            aria-expanded="false" aria-controls="collapseAddDocSalida"
            onclick="
            MakeRequestData('{{ route('resolucion-actualizar', $info->EVAL_ID) }}', '#contenidoResolucion', true, '#modal-used', 'POST',
                    2, '#FormEditResolucion', true, true)">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
