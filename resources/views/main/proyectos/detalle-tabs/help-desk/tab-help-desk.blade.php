<div class="row">
    <div class="col-12 d-flex justify-content-between">
            <h3>Registro de llamadas telefónicas y correos electrónicos</h3>
            <button class="btn btn-primary mb-2" type="button"
            onclick="
            MakeRequestData('{{route('tabHelpDesk-modal')}}', '#modal-content', true, '#modal-used', 'POST',
                            2, '', false, false, ['Id/0', 'Total/0', 'Contenedor/#tabhelp_desk'])">
                Nuevo registro &nbsp; <i class="fas fa-plus"></i>
            </button>
    </div>
    <div class="col-12" id="tabhelp_desk">


        @foreach($lstHelpDesk as $key => $item)
            @include('main.proyectos.detalle-tabs.help-desk.item-help-desk')
        @endforeach
    </div>
</div>
