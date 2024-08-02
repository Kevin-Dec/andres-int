<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 col-md-9 col-lg-10">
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
            <div class="col-sm-12 col-md-3 col-lg-2 d-flex align-items-center">
                <a target="_blank" href="{{$item->DOCU_ADJUNTO}}" class="btn btn-outline-secondary" > <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
            </div>
        </div>
    </div>
</div>
