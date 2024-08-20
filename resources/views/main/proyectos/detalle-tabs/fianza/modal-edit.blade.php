<x-modal-card>

    @slot('titulo')
    Editar fianza
    @endslot

    @slot('body')
    <form id="form_fianza" method="post" enctype="multipart/form-data">
        <div class="row px-0 ">
            @csrf
            <input type="hidden" class="form-control" name="Id" id="Id" value="{{ $item->SOLF_ID }}">

            <div class="alert alert-success" role="alert">
                <div class="row">
                    <div class="col-3">
                        <div class="row">

                            <div class="input-group mb-3">
                                <p class="mr-2">Cerrar elaboración </p>
                                <div class="input-group-prepend ml-2">
                                    <div class="input-group-text">
                                        <input type="checkbox" name="checkElaborado" id="checkElaborado" @if($item->SOLF_ELABORADO) checked disabled @endif>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-9">
                        <label for="">Al cerrar la elaboración del documento, automaticamente se envia un correo electronico para la aprobación y posterior, el envio del documento al titular por medio de la plataforma ambiental.</label>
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
                                        @if ($item->FIRMA_ELECTRONICA == 0)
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

            <div class="col-sm-12 col-md-12 mt-2">
                <div class="mb-3">
                    <label class="form-label"> Plazo <i>(Ingrese el plazo sólo si aplica, del contrario deje el campo vacio.)</i></label>
                    <input type="number" name="SOLF_PLAZO_DOC" id="SOLF_PLAZO_DOC" class="form-control" value="{{old('SOLF_PLAZO_DOC', $item->SOLF_PLAZO_DOC ?? '')}}" min="0" placeholder="Plazo en días" step="1">
                </div>
            </div>

            <div class="col-6 px-0">
                <div class="card p-3">
                    <div class="row">
                        <h2>Solicitud de fianza</h2>
                        <hr class="bg-secundary shadow border-1 border-top border-secundary my-0">
                        <div class="col-sm-12 col-md-6 mt-md-3">
                            <div class="mb-3">
                                <label class="form-label"> Monto </label>
                                <input type="number" name="SOLF_MONTO" id="SOLF_MONTO" class="form-control" value="{{old('SOLF_MONTO', $item->SOLF_MONTO ?? '')}}" min="0" placeholder="$0.00" step=".01">
                                @error('SOLF_MONTO')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 mt-md-3">
                            <div class="mb-3">
                                <label class="form-label"> Plazo </label>
                                <input type="number" name="SOLF_PLAZO" id="SOLF_PLAZO" class="form-control" value="{{old('SOLF_PLAZO', $item->SOLF_PLAZO ?? '')}}" min="0" placeholder="Meses" step="1">
                                @error('SOLF_PLAZO')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label"> Documento adjunto </label>
                                <input type="file" class="form-control" name="DOCU_ADJUNTO" id="DOCU_ADJUNTO">
                                @error('DOCU_ADJUNTO')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label"> Notas </label>
                                <textarea class="form-control" name="SOLF_NOTAS" id="SOLF_NOTAS" cols="4" rows="2">{{ $item->SOLF_NOTAS }}</textarea>
                                @error('SOLF_NOTAS')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 px-0">
                <div class="card p-3">
                    <div class="row p-0">
                        <h2>Convenio</h2>
                        <hr class="bg-secundary shadow border-1 border-top border-secundary my-0">
                        <div class="col-sm-12 mt-3">
                            <div class="mb-3">
                                <label class="form-label"> Para el cumplimiento de la compensación ambiental </label>
                                <select class="form-select" name="FOND_ID" id="FOND_ID">
                                    <option value="0">Seleccione una opción</option>
                                    @foreach($lstFondo as $key => $opcion)
                                        <option value="{{$opcion->FOND_ID}}" {{ old('CONV_ID', !empty($item->CONV_ID) && $item->CONV_ID == $opcion->FOND_ID ? 'selected':'')}}>{{$opcion->FOND_NOMBRE}}</option>

                                    @endforeach
                                </select>
                                @error('CONV_ID')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label"> Monto </label>

                                <input type="number" name="CONV_MONTO" id="CONV_MONTO" class="form-control" value="{{old('CONV_MONTO', $item->CONV_MONTO ?? '')}}" min="0" placeholder="$0.00" step=".01">
                                @error('CONV_MONTO')
                                <br><small>El técnico a asignar es requerido</small>
                                @enderror
                            </div>
                        </div>



                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label"> Plazo </label>
                                <input type="number" name="CONV_PLAZO" id="CONV_PLAZO" class="form-control" value="{{old('CONV_PLAZO', $item->CONV_PLAZO ?? '')}}" placeholder="Meses" min="0" step="1">
                                @error('CONV_PLAZO')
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

        <button onclick="MakeRequestData('{{route('solicitud-fianza.actualizar')}}', '#{{$request->Contenedor}}',
                true, '#modal-used', 'POST', 2, '#form_fianza', true, true)"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" >
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
