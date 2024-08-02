<div id="helpdesk-item{{$item->PRHD_ID}}">
    <div class="card shadow mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-9 col-lg-10">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 class="font-weight-bold my-0 py-0"> {{ $item->USUA_NOMBRE }} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Nombre Usuario</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 id="PRHD_TELEFONO{{ $item->PRHD_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->PRHD_TELEFONO }} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Teléfono</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 id="PRHD_EMAIL{{ $item->PRHD_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->PRHD_EMAIL }} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Email</p>
                                </div>
                            </div>
                        </div>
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
                        <div class="col-sm-12">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 id="PRHD_NOTA{{ $item->PRHD_ID }}" class="font-weight-bold my-0 py-0"> {{ $item->PRHD_NOTA }} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Notas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-2 d-flex align-items-center">
                    <div class="row">
                        <div class="col-auto">
                            <button class="btn btn-warning mb-2" type="button"
                            onclick="
                            MakeRequestData('{{route('tabHelpDesk-modal')}}', '#modal-content', true, '#modal-used', 'POST',
2, '', false, false, ['Id/{{$item->PRHD_ID}}', 'Total/1', 'Contenedor/#helpdesk-item{{$item->PRHD_ID}}'])">
                                Editar &nbsp; <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
