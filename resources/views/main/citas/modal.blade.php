<x-modal-card>


    @slot('titulo')
        @if($Edit) {{$Info->title}} @else Sin titulo @endif- Cita
    @endslot

    @slot('body')

    <form class="row col-12 m-0 p-0" id="FormCita">
        @csrf

        <input type="hidden" value="@if($Edit){{$Info->id}}@else 0 @endif" name="Id" id="Id"/>

        <div class="input-group col-12 mb-2 row">
            <div class="col-xl-2 col-md-3 col-sm-12 d-flex align-items-center">
                <label>Asunto:</label>
            </div>
            <input type="text" class="form-control col-xl-9 col-md-9 col-sm-12" name="Asunto" id="Asunto" value="@if($Edit){{$Info->title}}@endif"/>
        </div>

        <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-2 row mt-3">
            <label class="form-check-label col-auto" for="TodoElDia">Acontecimiento de todo el día:</label>
            <input type="checkbox" @if($Edit && $Info->allDay == 1) checked  @endif class="form-check-input offset-1 col-auto" id="TodoElDia" name="TodoElDia">
        </div>

        <div class="col-xl-6 col-md-6 col-sm-12 mb-2">
            <label class="col-12">Ubicación:</label>
            <input type="text" class="form-control col-11" name="Ubicacion" id="Ubicacion" value="@if($Edit){{$Info->CITA_UBICACION}}@endif"/>
        </div>


        <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-2 row">
            <label class="col-12">Hora de inicio:</label>
            <div class="col-6"><input type="date" class="form-control" name="FInicio" id="FInicio" value="{{$FechaInicio}}"/></div>
            <div class="col-6"><input type="time" class="form-control" name="HInicio" id="HInicio" value="{{$HoraInicio}}"/></div>
        </div>


        <div class="col-xl-6 col-md-6 col-sm-12 mb-2">
            <label class="col-12">Etiqueta:</label>
            <select class="form-select col-11" name="Etiqueta" id="Etiqueta">
                @foreach($Etiquetas  as $Clave => $Valor)
                    <option @if($Edit && $Info->CITA_LABEL) selected @endif value="{{$Clave}}">{{$Valor}}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-2 row">
            <label class="col-12">Hora de inicio:</label>
            <div class="col-6"><input type="date" class="form-control" name="FFinal" id="FFinal" value="{{$FechaFin}}"/></div>
            <div class="col-6"><input type="time" class="form-control" name="HFinal" id="HFinal" value="{{$HoraFin}}"/></div>
        </div>

        <div class="col-xl-6 col-md-6 col-sm-12 mb-2">
            <label class="col-12">Mostrar hora como:</label>
            <select class="form-select col-11" name="TipoHora" id="TipoHora">
                @foreach($TiposHora  as $Clave => $Valor)
                    <option @if($Edit && $Info->CITA_STATUS) selected @endif value="{{$Clave}}">{{$Valor}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 mb-2">
            <label class="col-12">Recurso:</label>
            <select class="form-select col-11" id="Recurso" name="Recurso">
                <option value="" selected>(Cualquiera)</option>
                @foreach($Recursos as $Recurso)
                    <option @if($Edit && $Recurso->ResourceID == $Info->ResourceID) selected @endif value="{{$Recurso->UniqueID}}">{{$Recurso->ResourceNombre}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 mb-2">
            <label class="col-12">Descripción:</label>
            <textarea class="form-control col-12" style="min-height: 100px" id="Descripcion" name="Descripcion">@if($Edit){{$Info->CITA_DESCRIPCION}}@endif</textarea>
        </div>
    </form>

    @endslot


    @slot('opciones')

        @if($Edit)
            <button type="button" class="btn mx-2 text-white" style="background-color: #FFC107 !important;" onclick="ModificarItem('{{route('cita-editar')}}')">Modificar</button>
            <button type="button" class="btn btn-danger mx-2" onclick="ModificarItem('{{route('cita-eliminar')}}')">Eliminar</button>
        @else
            <button type="button" class="btn btn-primary mx-2" onclick="ModificarItem('{{route('cita-agregar')}}')">Agregar</button>
        @endif

        <button type="button" class="btn colorSea text-white mx-2" data-bs-dismiss="modal">Cancelar</button>
    @endslot

</x-modal-card>


<script>
    function ModificarItem(url){

        var form = $('#FormCita').serialize();
        $.ajax({
            url: url,
            type: 'POST',
            data: form,
            async : true,
            success: function(response){
                console.log(response);
                if(response == '00'){
                    calendar.refetchEvents();
				    $('#modal-principal').modal('hide');
                }else{
                    app.notificacion('error', 'Ha ocurrido un error.');
                }
            },
            error: function(response){
                console.log(response);
                app.notificacion('error', 'Ha ocurrido un error.');
            }
        });
    }

</script>
