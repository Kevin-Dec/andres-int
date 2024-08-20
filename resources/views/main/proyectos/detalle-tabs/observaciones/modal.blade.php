<script>
    function CambiarCheck(check) {
        if ($(check).prop('checked')) {
            $($(check).attr('inputId')).val(1);
        } else {
            $($(check).attr('inputId')).val(0)
        }
    }
</script>
<x-modal-card>

    @slot('titulo')
        Editar observación
    @endslot

    @slot('body')

        <form id="form_resolucion" method="post" enctype="multipart/form-data" novalidate>
            <div class="row px-0 ">

                @csrf
                <input type="hidden" name="Id" id="Id" value="{{ $item->OBSE_ID }}" />

                <div class="alert alert-success" role="alert">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">

                                <div class="input-group mb-1">
                                    <div class="input-group-prepend mr-2">
                                        <div class="input-group-text">
                                            <input type="checkbox" onclick="CambiarCheck(this)" name="checkElaborado"
                                                id="checkElaborado"
                                                @if ($item->OBSE_ELABORADO) checked disabled @endif
                                                value="{{ isset($item->OBSE_ELABORADO) ? $item->OBSE_ELABORADO : 0 }}"
                                                inputId="#Elaborado">
                                            <input type="hidden" id="Elaborado" name="Elaborado"
                                                value="{{ $item->OBSE_ELABORADO }}">
                                        </div>
                                    </div>

                                    <p class="mx-2 my-1">Cerrar elaboración</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="" class="small">Al cerrar la elaboración del documento, automaticamente se
                                envia un correo electronico para la aprobación y posterior, el envio del documento al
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


                <div class="col-12 px-0">
                    <div class="card p-3">
                        <div class="row">
                            <div class="form-check col-xl-6 col-md-6 col-sm-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="checkbox" onclick="CambiarCheck(this)" name="checkTecnica"
                                                @if ($item->OBSE_TECNICAS) checked @endif
                                                value="{{ $item->OBSE_TECNICAS }}" inputId="#Tecnica">
                                            <input type="hidden" id="Tecnica" name="Tecnica"
                                                value="{{ $item->OBSE_TECNICAS }}">

                                        </div>
                                    </div>
                                    &nbsp;
                                    <div class="mx-2 my-1">Presenta observaciones técnicas</div>
                                </div>
                            </div>

                            <div class="form-check col-xl-6 col-md-6 col-sm-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="checkbox" onclick="CambiarCheck(this)" name="checkLegal"
                                                @if ($item->OBSE_LEGALES) checked @endif
                                                value="{{ $item->OBSE_LEGALES }}" inputId="#OLegal">
                                            <input type="hidden" id="OLegal" name="OLegal"
                                                value="{{ $item->OBSE_LEGALES }}">
                                        </div>
                                    </div>
                                    <div class="mx-2 my-1">Presenta observaciones legales </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12 mt-2">
                                <div class="mb-3">
                                    <label class="form-label">Tipo de observaciones</label>
                                    <select name="Tipo" id="Tipo" class="form-select" required>
                                        @foreach ($TObservaciones as $info)
                                            <option value="{{ $info->TIPO_ID }}">{{ $info->TIPO_OBSERVACION }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12 mt-2">
                                <div class="mb-3">
                                    <label class="form-label"> Plazo <i>(Ingrese el plazo sólo si aplica, del contrario deje el campo vacio.)</i></label>
                                    <input type="number" name="OBSE_PLAZO" id="OBSE_PLAZO" class="form-control" value="{{old('OBSE_PLAZO', $item->OBSE_PLAZO ?? '')}}" min="0" placeholder="Plazo en días" step="1">
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label"> Notas </label>
                                    <textarea class="form-control" name="Notas" id="Notas" cols="4" rows="2" style="min-height: 115px;"
                                        required>{{ $item->OBSE_NOTAS }}</textarea>
                                </div>
                            </div>


                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label"> Archivo actual </label>
                                    <label class="form-label">
                                        @if (isset($item->OBSE_ADJUNTO))
                                            {{ $item->OBSE_ADJUNTO }}
                                        @else
                                            -
                                        @endif
                                    </label>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label"> Documento Adjunto </label>
                                    <input type="file" class="form-control" name="Documento" id="Documento">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    @endslot

    @slot('opciones')
        <button
            onclick="MakeRequestData('{{ route('proyectos.observacion-modificar') }}',
            '{{$request->Contenedor}}', true, '#modal-used', 'POST', 3, '#form_resolucion', true, true)"
            class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>
        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
