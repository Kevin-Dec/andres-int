<div class="col-12 m-0 p-0" id="tabdoc-{{$item->DOCU_ID}}-{{$item->TIPD_ID}}">

    <div class="card shadow mb-3" >
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="row">

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->created_at}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Fecha</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->CATE_ID}} </h4>
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->CATE_NOMBRE }} </h4> --}}
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Proceso evaluado</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->TIPD_NOMBRE}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Tipo de documento</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->DOCU_NOTA }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->DOCU_NOTA}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Notas</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->NOMBRE}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Prestador</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row col-12">

                    <div class="p-2 bd-highlight col-auto">
                        <a target="_blank" href="{{ VerDocumento($item->DOCU_ADJUNTO, $item->DOCU_MIGRADO, $item->EVAL_ID, $item->tipo) }}" class="btn btn-outline-secondary"><i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                    </div>

                    @if (in_array(24, Session::get('privilegios')))
                        <div class="p-2 bd-highlight col-auto">
                            <button class="btn btn-warning mb-2" type="button"
                                onclick="
                                MakeRequestData('{{route('tabDocs-modal')}}', '#modal-content', true, '#modal-used', 'POST',
                                        2, '', false, false, ['Tipo/0', 'Id/{{$item->DOCU_ID}}', 'Total/1', 'Contenedor/#tabdoc-{{$item->DOCU_ID}}-{{$item->TIPD_ID}}'])">
                                <i class="fas fa-edit"></i> &nbsp; Editar
                            </button>
                        </div>
                    @endif

                    <div class="p-2 bd-highlight col-auto">
                        @if(in_array(39, Session::get('privilegios')))
                            <button class="btn btn-danger"
                            onclick="MakeRequestData('{{route('proyectos.detalle-delete-documento')}}', '#tabdoc-{{$item->DOCU_ID}}-{{$item->TIPD_ID}}'
                                    , true, '', 'POST', 3, '', true, false, ['NeedAsk/#DocumentAlert','IdDocumento/{{$item->DOCU_ID}}'])">
                                <i class="fa fa-trash-alt"></i>&nbsp; Eliminar
                            </button>
                        @endif
                    </div>

                </div>

            </div>


        </div>
    </div>
</div>

