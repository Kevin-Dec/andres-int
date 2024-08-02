
<x-modal-card>

    @slot('titulo')
        Registrar actividad
    @endslot

    @slot('body')

    <div class="d-flex justify-content-start col-12 justify-content-start align-items-center p-2" style="background-color: #F5F599">
        <i class="fas fa-exclamation-triangle text-danger" style="font-size: 20px;"></i>
        <label class="col-11 mx-2">Al realizar el aviso del documento se le notificara al usuario Externo a través de un correo electrónico y la creación de una nota de comunicación dentro del sistema SEA.</label>
    </div>
    <label hidden class="d-none" id="lblNotificar">¿Esta seguro de realizar la actividad?</label>

    <form class="col-12 row mt-3" id="FormAviso" novalidate>
        @csrf
        <div class="input-group row m-0 mb-2">
            <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Referencia:</strong></div>
            <input type="text" readonly class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Referencia" name="Referencia"/>
        </div>

        <input type="hidden" value="{{$Accion}}" name="Accion" id="Accion"/>
        <input type="hidden" value="" name="SubTipo" id="SubTipo"/>
        <input type="hidden" value="" name="IdSubTipo" id="IdSubTipo"/>
        <input type="hidden" value="" name="IdEvaluacion" id="IdEvaluacion"/>
        <input type="hidden" value="" name="IdProyecto" id="IdProyecto"/>
        <input type="hidden" value="" name="Adjunto" id="Adjunto"/>
        <input type="hidden" value="" name="Usuario" id="Usuario"/>
        <input type="hidden" value="" name="Url" id="Url"/>

        <div class="input-group row m-0 mb-2">
            <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Tipo:</strong></div>
            <input type="text" readonly class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Tipo" name="Tipo" required/>
        </div>

        <div class="input-group row m-0 mb-2">
            <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Email aviso:</strong></div>
            <textarea type="text" class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="EmailAviso" name="EmailAviso" required>{{$Email}}</textarea>
        </div>

        <div class="input-group row m-0 mb-2">
            <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Notas validación:</strong></div>
            <textarea class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="NValidacion" name="NValidacion" required>Autorizado y firmado por Arq. Carlos Andrés Schonenberg Llach.</textarea>
        </div>

        <div class="input-group row m-0 mb-2">
            <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Notas de aviso:</strong></div>
            <textarea class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="NAviso" name="NAviso" style="min-height: 100px;" required>{{$NotaAviso}}</textarea>
        </div>
    </form>
    @endslot

    @slot('opciones')
        <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn btn-green text-white m-1" onclick="
        MakeRequestData('{{route('aviso_noti.GuardarInfo')}}', '', true, '', 'POST', 1, '#FormAviso', true, true, ['NeedAsk/#lblNotificar']);">Avisar</button>
        <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn colorSea text-white m-1" data-bs-dismiss="modal">Cancelar</button>
    @endslot

</x-modal-card>

<script>
    $('#Tipo').val($('#Item{{$NItem}}-Tipo').text());
    $('#Url').val($('#Item{{$NItem}}-Url').text());
    $('#Referencia').val($('#Item{{$NItem}}-IdItem').text());
    $('#SubTipo').val($('#Item{{$NItem}}-SubTipo').text());
    $('#IdSubTipo').val($('#Item{{$NItem}}-IdSubTipo').text());
    $('#IdEvaluacion').val($('#Item{{$NItem}}-IdEvaluacion').text());
    $('#Adjunto').val($('#Item{{$NItem}}-Adjunto').text());
    $('#IdProyecto').val($('#Item{{$NItem}}-IdProyecto').text());
    $('#Usuario').val($('#Item{{$NItem}}-Usuario').text());

</script>
