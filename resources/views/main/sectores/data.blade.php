<div id="SectoresTable">
    <div class="accordion" id="accordionExample">
        <h2 class="mb-0">
            <div class="row">
                <div class="col-12 d-flex justify-content-between ">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-target="#collapseOne-{{$dat->SECT_CODIGO}}" aria-expanded="false" aria-controls="collapseOne">
                        {{$dat->SECT_CODIGO}} - {{$dat->SECT_NOMBRE}}
                    </button>
                    <a  class="btn" id="nuevo"
                    onclick="MakeRequestData('{{route('sector.editar')}}', '#modal-content', true, '#modal-used', 'POST',
                    2, '', false, false, ['Id/0','Total/0','Accion/1','Contenedor/bodySectoresTable{{$dat->SECT_CODIGO}}', 'Padre/{{$dat->SECT_ID}}'])">
                        <i class="fas fa-plus"></i>
                        &nbsp;&nbsp;
                    </a>
                </div>
            </div>
        </h2>
        <div id="collapseOne-{{$dat->SECT_CODIGO}}" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead>
                        <tr>
                        </tr>
                    </thead>
                    <tbody id="bodySectoresTable{{$dat->SECT_CODIGO}}">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
