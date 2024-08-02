<div class="col-12 m-0 p-0" id="tabAuditoria-item{{$item->DOCU_ID}}">
    <div class="card shadow mb-3">
        <div class="card-body">
            <div class="row">

                <div class="col-12 text-end">
                    <a target="_blank" href="{{ VerDocumento($item->DOCU_ADJUNTO, $item->DOCU_MIGRADO, $item->EVAL_ID, $item->tipo)}}" class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                    <button class="btn btn-warning ms-2" type="button"
                        onclick="MakeRequestData('@if(!isset($EsEvaluacion)) {{route('tabAuditoria-modal')}} @else{{route('tabEval-modal')}}@endif', '#modal-content', true, '#modal-used', 'POST',
                                2, '', false, false, ['Id/{{$item->DOCU_ID}}', 'Total/0', 'Contenedor/#tabAuditoria-item{{$item->DOCU_ID}}'])">
                        <i class="fas fa-edit"></i> &nbsp; Editar
                    </button>
                    <button class="btn btn-danger ms-2"
                    onclick="MakeRequestData('{{route('proyectos.detalle-delete-documento')}}', '#tabAuditoria-item{{$item->DOCU_ID}}'
                    , true, '', 'POST', 3, '', true, false, ['NeedAsk/#DocumentAlert','IdDocumento/{{$item->DOCU_ID}}'])"> <i class="text-secundary fas fa-trash"></i> &nbsp; Eliminar </button>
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
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->CATE_NOMBRE}}</h4>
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

                    </div>
                </div>





            </div>
        </div>
    </div>
</div>

