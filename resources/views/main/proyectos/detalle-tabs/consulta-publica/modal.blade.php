<x-modal-card>

    @slot('titulo')
        Consulta publica
    @endslot

    @slot('body')
        <div class="row">
            {{-- Alerta --}}
            <div class="alert alert-success" role="alert">
                <div class="row">
                    <div class="col-3">
                        <div class="row">

                            <div class="input-group mb-3">
                                <p class="mr-2">Cerrar elaboración </p>
                                <div class="input-group-prepend ml-2">
                                    <div class="input-group-text">
                                        <input type="checkbox" aria-label="Checkbox for following text input"
                                            @if ($item->CONP_ELABORADO == 1) readonly checked @endif
                                            onchange="setCheckStatus( '#ElaboradoCheckForm{{ $item->CONP_ID }}', this);">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-9">
                        <label for="">Al cerrar la elaboración del documento, automaticamente se
                            envia un correo electronico para la aprobación y posterior, el envio
                            del documento al titular por medio de la plataforma
                            ambiental.</label>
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

            <form id="form-consulta-publica" novalidate>

                <input type="hidden" name="proyecto" value="{{$item->PROY_ID}}">

                <div class="col-sm-12 col-md-12 mt-2">
                    <div class="mb-3">
                        <label class="form-label"> Plazo <i>(Ingrese el plazo sólo si aplica, del contrario deje el campo vacio.)</i></label>
                        <input type="number" name="CONP_PLAZO" id="CONP_PLAZO" class="form-control" value="{{old('CONP_PLAZO', $item->CONP_PLAZO ?? '')}}" min="0" placeholder="Plazo en días" step="1">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="col-sm-12">
                            <div class="mb-3">
                                <label class="form-label"> Tipo de documento </label>

                                @if ($item->CONP_APROBADA)
                                    <input type="text" readonly value="{{$item->CONP_TIPO}}"
                                    class="form-control" id="CONP_TIPO" name="CONP_TIPO">
                                @else

                                    <select class="form-select" name="CONP_TIPO" id="CONP_TIPO">
                                        <option value="A" {{ $item->CONP_TIPO == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ $item->CONP_TIPO == 'B' ? 'selected' : '' }}>B</option>
                                    </select>
                                @endif

                            </div>
                        </div>
                        <div class="col-12">
                            <div class="my-1">
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Emisión de nota</p>
                                </div>
                                <div class="row my-0 py-0 ">
                                    <h4 class="font-weight-bold my-0 py-0">
                                        {{ \Carbon\Carbon::parse($item->CONP_FCREACION)->format('d/m/Y h:i a') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 my-2">
                            <div class="my-1">
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Documento</p>
                                    @if (!$item->CONP_APROBADA)
                                        <input type="file" name="documento" id="documento" class="form-control">
                                    @endif
                                </div>
                                <div class="row my-0 py-0 ">
                                    <h4 class="font-weight-bold my-0 py-0"> URL.:
                                        {{ $item->CONP_ADJUNTO }} </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label"> Notas </label>
                                <textarea {{ $item->CONP_APROBADA ? 'readonly' : '' }} class="form-control" name="CONP_NOTAS" id="CONP_NOTAS"
                                    cols="4" rows="3">{{ $item->CONP_NOTAS }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="row">
                            @csrf
                            <input type="hidden" class="form-control" name="CONP_ID" id="CONP_ID"
                                value="{{ $item->CONP_ID }}">
                            <input type="hidden" class="form-control" name="Aprobado"
                                id="ElaboradoCheckForm{{ $item->CONP_ID }}" value="{{ $item->CONP_APROBADA }}">

                            <div class="col-12">

                                <div class="card p-3">
                                    <h3>Parámetros de inicio de la consulta pública</h3>
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Fecha de inicio
                                                </label>
                                                @if ($item->CONP_ELABORADO!=1)

                                                    <input type="date" name="CONP_FINICIO" id="CONP_FINICIO"
                                                    class="form-control" >
                                                @else
                                                    <input type="text" readonly class="form-control" value="{{ \Carbon\Carbon::parse($item->CONP_FINICIO)->format('d/m/Y') }}">
                                                @endif

                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Fecha de fin
                                                </label>
                                                @if ($item->CONP_ELABORADO!=1)
                                                    <input type="date" name="CONP_FFIN"
                                                         id="CONP_FFIN"
                                                        class="form-control" >
                                                @else
                                                    <input type="text" readonly class="form-control" value="{{ \Carbon\Carbon::parse($item->CONP_FFIN)->format('d/m/Y') }}">
                                                @endif

                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label"> Lugar </label>
                                                @if($item->CONP_ELABORADO!=1)
                                                    <textarea class="form-control" name="CONP_LUGAR" id="CONP_LUGAR" cols="4" rows="3"
                                                    ></textarea>

                                                @else
                                                    <textarea readonly class="form-control"  cols="4" rows="3"
                                                    value="{{ $item->CONP_LUGAR }}"></textarea>
                                                @endif


                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    @endslot

    @slot('opciones')

        @if ($item->CONP_ELABORADO != 1)
            <div class="col-auto">
                <button
                    onclick="MakeRequestData('{{ route('consulta-publica.actualizar', $item->CONP_ID) }}', '#consulta-{{ $item->CONP_ID }}', true, '#modal-used', 'POST',
                    3,'#form-consulta-publica', true, true, ['NeedAsk/#lblConsultAsk'])"
                    class="btn btn-success mb-2">
                    Guardar &nbsp; <i class="fas fa-save"></i>
                </button>
            </div>
        @endif

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
