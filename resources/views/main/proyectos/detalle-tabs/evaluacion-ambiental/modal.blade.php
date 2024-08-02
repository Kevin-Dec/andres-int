<x-modal-card>

    @slot('titulo')
        Agregar documento
    @endslot

    @slot('body')
    <form id="form_MedioAmb" action="{{ route('documento.guardar') }}" method="post" enctype="multipart/form-data" novalidate>
        <div class="row">
            @csrf
            <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $request->proyecto }}">
            <input type="hidden" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $request->evaluacion }}">
            <input type="hidden" class="form-control" name="TABLA_REFERENCIA" id="TABLA_REFERENCIA" value="EVALUACION_OTROS">
            <input type="hidden" name="Actividad" id="ActividadForm" value="{{$tipoDocumento[0]->ACTI_ID}}"/>
            <input type="hidden" name="Vista" id="Vista" value="0"/>

            @if (isset($request->NoMail))
                <input type="hidden" name="NoMail" value="1">
            @endif


            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <label class="form-label"> Tipo de documento </label>
                    <select class="form-select" name="TIPD_ID" id="TIPD_ID" required onchange="$('#ActividadForm').val($('#TIPD_ID option:selected').attr('actividad'));">
                        @foreach ($tipoDocumento as $item)
                            <option value="{{ $item->TIPD_ID }}" actividad="{{$item->ACTI_ID}}">{{$item->TIPD_NOMBRE}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <label class="form-label"> Notas </label>
                    <textarea class="form-control" name="DOCU_NOTA" id="DOCU_NOTA" cols="4" rows="3" required></textarea>
                </div>
            </div>
            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <label class="form-label"> Documento adjunto </label>
                    <input type="file" class="form-control" name="DOCU_ADJUNTO" id="DOCU_ADJUNTO">
                </div>
            </div>
        </div>
    </form>

    @endslot


    @slot('opciones')
        <button onclick="MakeRequestData('{{ route('documento.guardar') }}', '#listDocsEvaluacion'
                    , true, '#modal-used', 'POST', 0, '#form_MedioAmb', true, true)"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
