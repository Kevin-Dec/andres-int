<x-modal-card>

    @slot('titulo')
        Formulario de edicion
    @endslot

    @slot('body')
        <form class="row" id="FrmCargaTrabajo">
            @csrf

            <input type="hidden" name="id" value="{{$Info->ID_ASIGNACION_TECNICOS}}">


            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>IDENTIFICADOR</strong></label>
                <input type="text" name="IDENTIFICADOR" class="form-control" readonly value={{$Info->IDENTIFICADOR}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>PROYECTO</strong></label>
                <input type="text" name="PROYECTO" class="form-control" readonly value={{$Info->PROYECTO}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>TITULAR</strong></label>
                <input type="text" name="TITULAR" class="form-control" readonly value={{$Info->TITULAR}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>FECHA INGRESO</strong></label>
                <input type="text" name="FECHA_INGRESO" class="form-control" readonly value={{$Info->FECHA_INGRESO}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>CATEGORIA</strong></label>
                <input type="text" name="CATEGORIA" class="form-control" readonly value={{$Info->CATEGORIA}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>TECNICO</strong></label>
                <input type="text" name="TECNICO" class="form-control" readonly value={{$Info->TECNICO}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>FECHA ACTIVIDAD SEGUN_SISTEMA</strong></label>
                <input type="date" name="FECHA_ACTIVIDAD_SEGUN_SISTEMA" class="form-control" value={{$Info->FECHA_ACTIVIDAD_SEGUN_SISTEMA}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>ACTIVIDAD SEGUN SISTEMA</strong></label>
                <input type="text" name="ACTIVIDAD_SEGUN_SISTEMA" class="form-control" readonly value={{$Info->ACTIVIDAD_SEGUN_SISTEMA}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>SITUACION ACTUAL</strong></label>
                <input type="text" name="SITUACION_ACTUAL" class="form-control"  value={{$Info->SITUACION_ACTUAL}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>PROXIMO PASO</strong></label>
                <input type="text" name="PROXIMO_PASO" class="form-control" value={{$Info->PROXIMO_PASO}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>FECHA PROXIMO PASO</strong></label>
                <input type="date" name="FECHA_PROXIMO_PASO" class="form-control"  value={{$Info->FECHA_PROXIMO_PASO}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>FECHA PROGRAMA VISITA</strong></label>
                <input type="date" name="FECHA_PROGRAMA_VISITA" class="form-control" value={{$Info->FECHA_PROGRAMA_VISITA}}>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>COMENTARIOS</strong></label>
                <textarea name="COMENTARIOS" id="" cols="30" rows="10" class="form-control">{{$Info->COMENTARIOS}}</textarea>
            </div>


            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-3">
                <label class="form-label"><strong>ACTIVO</strong></label>
                <select name="Activo" id="Activo" class="form-control">
                    <option value="{{$Info->ACTIVO == 1 ? 'selected' : ''}}">ACTIVO</option>
                    <option value="{{$Info->ACTIVO == 0 ? 'selected' : ''}}">INACTIVO</option>
                </select>
            </div>



        </form>
    @endslot

    @slot('opciones')
        <button class="btn btn-success"
        onclick="SaveInfo()">
            <i class="fas fa-save"></i> &nbsp; Guardar
        </button>

        <button class="btn btn-danger ms-3">
            <i class="fas fa-times"></i> &nbsp; Cancelar
        </button>

    @endslot
</x-modal-card>
<script>
        function SaveInfo(){
        // console.log("entro");
        let data = '';
        $('#Instituciones').val('');

        $('#DataAdded .institucion').each(function(){
            data += '|' + $(this).html();
        });

        $('#Instituciones').val(data);

        MakeRequestData('{{route('proyectosactualizar.guardar')}}', '#item-{{$Info->ID_ASIGNACION_TECNICOS}}',  true, '#bigmodal-used', 'POST',
        7, '#FrmCargaTrabajo', true, true)
    }

</script>
