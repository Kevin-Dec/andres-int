<script>
    $('#Referencia').val($('#Item{{$NItem}}-IdItem').text());
    $('#Descripcion').val($('#Item{{$NItem}}-Descripcion').text());
    $('#Adjunto').val($('#Item{{$NItem}}-Adjunto').text());
    $('#IdEvaluacion').val($('#Item{{$NItem}}-IdEvaluacion').text());
    $('#IdProyecto').val($('#Item{{$NItem}}-IdProyecto').text());
    $('#Usuario').val($('#Item{{$NItem}}-Usuario').text());

</script>


<x-modal-card>

    @slot('titulo')
        Verificación de documento
    @endslot

    @slot('body')

        <div class="d-flex justify-content-start col-12 justify-content-start align-items-center p-2" style="background-color: #F5F599">
            <i class="fas fa-exclamation-triangle text-danger" style="font-size: 20px;"></i>
            <label class="col-11 mx-2">{{$Titulo}}</label>
        </div>
        <label hidden class="d-none" id="lblNotificar">¿Esta seguro de realizar la actividad?</label>

        <form class="col-12 row mt-3" id="FormAviso">
            @csrf
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Referencia:</strong></div>
                <input type="text" readonly class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Referencia" name="Referencia"/>
            </div>

            <input type="hidden" value="{{$Accion}}" name="Accion" id="Accion"/>
            <input type="hidden" value="" name="IdEvaluacion" id="IdEvaluacion"/>
            <input type="hidden" value="" name="Adjunto" id="Adjunto"/>
            <input type="hidden" value="" name="IdProyecto" id="IdProyecto"/>
            <input type="hidden" value="" name="Usuario" id="Usuario"/>
            <input type="hidden" value="" id="IdCatego" >
            <input type="hidden" value="" id="IdActivi" >

            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Evaluación:</strong></div>
                <select type="text" class="proceso form-control small text-black col-xl-7 col-md-12 col-sm-12" id="EVAL_ID" name="EVAL_ID"
                    onchange="$('#IdCatego').val($('#Cate-' + $(this).val()).attr('idcate')); $('#IdActivi').val($('#Cate-' + $(this).val()).attr('idacti')); filterSelectorToEachAnotherType( '{{route('procesos-por-tipo')}}', 'IdCatego', 'IdActivi', 'Tipo')" required>
                    @foreach ($Evaluaciones as $Noty)
                        @if($Noty->CATE_ID == $IdCate)
                            <option selected id="Cate-{{$Noty->EVAL_ID}}" idcate="{{$Noty->CATE_ID}}" idacti="{{$Noty->ACTI_ID}}" idproy="{{$Noty->PROY_ID}}" value="{{$Noty->EVAL_ID}}">Evaluación {{$Noty->EVAL_ID}} {{$Noty->CATEGORIA}}</option>
                        @else
                            <option id="Cate-{{$Noty->EVAL_ID}}" idcate="{{$Noty->CATE_ID}}" idacti="{{$Noty->ACTI_ID}}" idproy="{{$Noty->PROY_ID}}" value="{{$Noty->EVAL_ID}}">Evaluación {{$Noty->EVAL_ID}} {{$Noty->CATEGORIA}}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Tipo:</strong></div>
                <select type="text" class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Tipo" name="Tipo" required>
                    @foreach($TipoDocs as $Doc)
                        @if($Doc->TIPD_ID == $Tipo)
                            <option selected value="{{$Doc->TIPD_ID}}">{{$Doc->TIPD_NOMBRE}}</option>
                        @else
                            <option value="{{$Doc->TIPD_ID}}">{{$Doc->TIPD_NOMBRE}}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Descripción documento:</strong></div>
                <textarea type="text" class="form-control small text-black col-xl-7 col-md-12 col-sm-12" readonly id="Descripcion" name="Descripcion" required></textarea>
            </div>

            <div class="form-check col-11 offset-1">
                <input class="form-check-input" type="checkbox" id="Check1" value="" onclick="AddMail()">
                <label class="form-check-label text-justify small" for="Check1">
                    Avisar a la Gerencia de evaluación ambiental
                </label>
            </div>

            <div class="form-check col-11 offset-1">
                <input class="form-check-input" type="checkbox" id="Check2" value="" onclick="AddMail()">
                <label class="form-check-label text-justify small" for="Check2">
                    Avisar a la Gerencia de Cumplimiento ambiental
                </label>
            </div>

            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Correos a notificar:</strong></div>
                <textarea class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Mails" name="Mails" required></textarea>
            </div>

            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-4 col-md-12 col-sm-12"><strong>Notas:</strong></div>
                <textarea class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Notas" name="Notas" style="min-height: 100px;" required></textarea>
            </div>
            <div class="row m-auto">

            </div>
        </form>
    @endslot

    @slot('opciones')
    <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn {{$BtnColor}} text-white m-1" onclick="
    MakeRequestData('{{route('aviso_noti.GuardarInfoTitular')}}', '', true, '', 'POST', 1, '#FormAviso', true, true, ['NeedAsk/#lblNotificar'])"
    >{{$BtnText}}</button>
    <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn colorSea text-white m-1" data-bs-dismiss="modal">Cancelar</button>
    @endslot

</x-modal-card>

<script>

    function AddMail(){
        $('#Mails').val('');

        if( $('#Check1').prop('checked') && !$('#Check2').prop('checked')){
            $('#Mails').val('celeste.melendez@marn.gob.sv');
        }

        if( $('#Check2').prop('checked') && !$('#Check1').prop('checked')){
            $('#Mails').val('w.herrera@marn.gob.sv; ana.melendez@marn.gob.sv');
        }

        if( $('#Check1').prop('checked') && $('#Check2').prop('checked')) {
            $('#Mails').val('w.herrera@marn.gob.sv; ana.melendez@marn.gob.sv; celeste.melendez@marn.gob.sv');
        }
    }

</script>
