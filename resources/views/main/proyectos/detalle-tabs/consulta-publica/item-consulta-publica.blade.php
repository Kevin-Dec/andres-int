<div class="card shadow mb-3" id="docitem-{{$item->DOCU_ID}}">
    <div class="card-body">
        <div class="row">

            <div class="row col-12 text-end">
                <div class="col-auto">
                    <a target="_blank" href="{{ VerDocumento($item->DOCU_ADJUNTO, $item->DOCU_MIGRADO, $item->EVAL_ID, $item->tipo) }}" class="btn btn-outline-secondary" > <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                </div>

                @if (in_array(24, Session::get('privilegios')))
                    <div class="ms-2 bd-highlight col-auto">
                        <button class="btn btn-warning mb-2" type="button"
                            onclick="MakeRequestData('{{route('consulta-publica.modal')}}', '#modal-content', true, '#modal-used', 'POST',
                                    2, '', false, false, ['Tipo/0', 'Id/{{$item->DOCU_ID}}', 'Total/1', 'Contenedor/#docitem-{{$item->DOCU_ID}}'])">
                            <i class="fas fa-edit"></i> &nbsp; Editar
                        </button>
                    </div>
                @endif
            </div>

            <div class="col-12">
                <div class="row">

                    <div class="col-sm-12 col-md-6">
                        <div class="my-1">
                            <div class="row my-0 py-0 ">
                                <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }} </h4>
                            </div>
                            <div class="row my-0 py-0">
                                <p class="text-muted my-0 py-0">Fecha</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="my-1">
                            <div class="row my-0 py-0 ">
                                <h4 class="font-weight-bold my-0 py-0"> {{ $item->CATE_NOMBRE }} </h4>
                            </div>
                            <div class="row my-0 py-0">
                                <p class="text-muted my-0 py-0">Proceso evaluado</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="my-1">
                            <div class="row my-0 py-0 ">
                                <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4>
                            </div>
                            <div class="row my-0 py-0">
                                <p class="text-muted my-0 py-0">Tipo de documento</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="my-1">
                            <div class="row my-0 py-0 ">
                                <h4 class="font-weight-bold my-0 py-0"> {{ $item->DOCU_NOTA }} </h4>
                            </div>
                            <div class="row my-0 py-0">
                                <p class="text-muted my-0 py-0">Notas</p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
