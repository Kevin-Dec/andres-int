<x-modal-card>

    @slot('titulo')
        Formulario documentos
    @endslot

    @slot('body')

        <label class="d-none" hidden id="DocsTab">@if($Docitem->DOCU_ID == 0)¿Estas seguro que quires agregar un nuevo documento? @else ¿Estas seguro que quieres modificar el documento? @endif</label>
        <form id="form_docsSalida" action="{{ route('documento.guardar') }}" method="post" enctype="multipart/form-data" novalidate>
            <div class="row">
                @csrf

                <input type="hidden" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $EvalActual->EVAL_ID }}">
                <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $EvalActual->PROY_ID }}">
                <input type="hidden" class="form-control" name="IdDoc" id="IdDoc" value="{{ $request->Id }}">

                <div class="alert alert-info" role="alert">
                    <div class="row">
                        <div class="col-3">
                            <div class="row">

                                <div class="input-group mb-3">
                                    <p class="mr-2">Firma electrónica &nbsp</p>
                                    <div class="input-group-prepend  ml-2">
                                        <div class="input-group-text form-control">
                                            @if ($Docitem->FIRMA_ELECTRONICA == 0)
                                                <input type="checkbox"   name="checkFirmaElectronica">
                                            @else
                                                <input type="checkbox"  name="checkFirmaElectronica"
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

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Tipo de documento </label>
                        <select class="form-select" name="TIPD_ID" id="TIPD_ID" required>
                            @foreach ($TipoDocs as $item)
                                @if($item->TIPD_ID == $request->Tipo)
                                    <option selected value="{{$item->TIPD_ID}}">{{$item->TIPD_NOMBRE}}</option>
                                @else
                                    <option value="{{$item->TIPD_ID}}">{{$item->TIPD_NOMBRE}}</option>
                                @endif
                                {{-- <option value="{{ $item->TIPD_ID }}" @if($Docitem->TIPD_ID == $item->TIPD_ID) selected @endif>{{$item->TIPD_NOMBRE}}</option> --}}
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Plazo <i>(Ingrese el plazo sólo si aplica, del contrario deje el campo vacio.)</i></label>
                        <input type="number" name="DOCU_PLAZO" id="DOCU_PLAZO" class="form-control" value="{{old('DOCU_PLAZO', $item->DOCU_PLAZO ?? '')}}" min="0" placeholder="Plazo en días" step="1">
                    </div>
                </div>

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Notas </label>
                        <textarea class="form-control" name="DOCU_NOTA" id="DOCU_NOTA" cols="4" rows="3" required>{{$Docitem->DOCU_NOTA}}</textarea>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label"> Documento adjunto </label>
                        <input type="file" class="form-control" name="DOCU_ADJUNTO" id="DOCU_ADJUNTO">
                    </div>
                </div>
                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Asignar Prestador</label>
                        <select class="form-select" name="id" id="id">
                            @foreach ($Prestadores as $item)
                                @if($item->id == $Docitem->ID_PRESTADOR)
                                    <option selected value="{{$item->id}}">{{$item->NOMBRE}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->NOMBRE}}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </form>

    @endslot

    @slot('opciones')
        <button class="btn btn-success mb-2" type="button" data-toggle="collapse" data-target="#collapseAddDocSalida" aria-expanded="false" aria-controls="collapseAddDocSalida"
            onclick="MakeRequestData('{{$request->Url}}', 'contenidoDocumentos', true, '#modal-used', 'POST',
            {{ $request->Id == 0 ? 6 : 3 }}, '#form_docsSalida', true, true, ['NeedAsk/#DocsTab'])">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>
        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>



