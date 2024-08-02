@extends('layouts.template-detail')
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
@endsection
@section('content')

    <div class="modal fade" id="modal-rechazo" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <x-modal-card>

                    @slot('titulo')
                        Rechazar titular
                    @endslot

                    @slot('body')
                    <form id="FormRechazo" novalidate>
                        @csrf
                        <input type="hidden" name="id" value="{{$data_req->TITU_ID}}">
                        <div class="mb-3">
                            <label class="form-label">Motivo del rechazo</label>
                            <textarea type="text" class="form-control" name="motivo"
                            cols="30" rows="10" id="motivo" required></textarea>
                        </div>

                    </form>

                    @endslot


                    @slot('opciones')

                        <button onclick="MakeRequestData('{{ route('titulares.rechazar') }}'
                                , '#resultado-titular', true, '', 'POST', 3, '#FormRechazo', true)"
                                class="btn btn-success mb-2" type="button" data-dismiss="modal">
                            Guardar &nbsp; <i class="fas fa-save"></i>
                        </button>

                        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-dismiss="modal" aria-label="Close">
                            Cancelar &nbsp; <i class="fas fa-times"></i>
                        </button>
                    @endslot

                </x-modal-card>
            </div>
        </div>
    </div>


    @php
    $NullVal = 'No disponible';
    @endphp
    <div class="col-12" id="data-table">
        <div id="aprobar"></div>
        <div id="rechazar"></div>
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">

                    <h2 class="page-title">
                        <button onclick="window.history.back()" class="btn btn-white" data-toggle="tooltip"
                            title="Regresar"><i class="fas fa-chevron-left"></i> &nbsp; Regresar </button>
                        &nbsp;&nbsp;DETALLE DEL TITULAR
                    </h2>
                </div>

                @if ($data_req->TITE_ID == 1)
                    @if (in_array(28, Session::get('privilegios')))
                        <div class="col-auto ms-auto d-print-none estado_titular" id="resultado-titular">
                            <div class="input-group">
                                <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">Acciones</button>
                                <div class="dropdown-menu" style="margin: 0px;">
                                    <button type="buttton" class="dropdown-item text-success" data-toggle='tooltip'
                                        title="aprobar"
                                        onclick="MakeRequestData('{{ route('titulares.aprobar', $data_req->TITU_ID) }}',
                                            '#resultado-titular', true, '', 'POST', 3, '', true)">
                                        <i class="text-success fas fa-check"></i>&nbsp;&nbsp;Aprobar
                                    </button>

                                    <button type="button" class="dropdown-item text-danger"
                                        data-toggle="modal" data-target="#modal-rechazo">
                                        <i class="text-danger fas fa-times-circle"></i>&nbsp;&nbsp;Rechazar
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    @include('main.titulares.estado-titular', ['estado' => $data_req->estado])
                @endif
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-sm-12 col-md-6">
                        <div class="card">
                            <div class="card-body px-4">

                                <div class="row mb-4">
                                    <div class="col-1 d-flex justify-content-end"><a><i
                                                class="text-center fas fa-info"></i></a></div>
                                    <div class="col-11">
                                        <h3 class="title">Información General</h3>
                                    </div>
                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->TITU_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Nombre completo</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->TITU_NOMBRE_CORTO ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Nombre corto</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->tipo_titular->TIPT_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Tipo entidad</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->relacion_titular->RELT_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Relación con entidad</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->TITU_DUI ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">DUI</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->TITU_NIT ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">NIT</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->municipios->departamentos->DEPA_NOMBRE ?? $NullVal }}
                                                </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Departamento</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->municipios->MUNI_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Municipio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-12">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="font-weight-bold my-0 py-0">
                                                    {{ $data_req->TITU_DIRECCION ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="text-muted my-0 py-0">Dirección</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($data_req->TITU_RECHAZO)

                                        <div class="col-12 mt-2">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $data_req->TITU_RECHAZO ?? '' }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Motivo de rechazo</p>
                                                </div>
                                            </div>
                                        </div>

                                    @endif
                                </div>


                            </div>
                        </div>
                    </div>

                    @foreach ($Contactos as $item)
                        @php
                            $diferenciaDias = now()->diffInDays($item->fecha_insert);
                        @endphp
                        <div class="col-sm-12 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-user"></i></a></div>
                                        <div class="d-flex justify-content-between col-11">
                                            <div class="d-flex justify-content-start">
                                                <h3 class="title">Información de
                                                    {{ $item->tipo_titular_datos->TITDA_NOMBRE ?? $NullVal }}
                                                </h3>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                @if ($diferenciaDias <= 5 && $item->TEMPORAL_ID != NULL)
                                                <span class="badge bg-success heartBeat"><strong>ACTUALIZACIÓN</strong></span>
                                                @endif
                                            </div>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_NOMBRE ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Nombres</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_APELLIDO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Apellidos</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_TELEFONO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Teléfono fijo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_CELULAR ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Teléfono móvil</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_CORREO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Correo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div hidden class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_FAX ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Fax</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        @if ($item->TITD_TIPO_AUTORIZACION==1)
                                                            Proceso de Evaluación Ambiental
                                                        @elseif($item->TITD_TIPO_AUTORIZACION==2)
                                                            Ingreso de Informes Operacionales Anual
                                                        @else
                                                            {{ $item->TITD_TIPO_AUTORIZACION ?? $NullVal }}
                                                        @endif
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Tipo de Autorización</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_DUI ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">DUI</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $item->TITD_NIT ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">NIT</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    <div class="col-sm-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-1 d-flex justify-content-end"><a><i class="fas fa-file-pdf"></i></a>
                                    </div>
                                    <div class="col-11">
                                        <h3 class="title">Documentos del titular</h3>
                                    </div>
                                    <hr class="bg-danger border-4 border-top border-primary my-1">

                                    @if (isset($data_req->TITU_ADJUNTO_DUI))
                                        <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                            <div class="card p-2">
                                                <h5 class="title m-0">DUI TITULAR</h5>
                                                <hr class="bg-danger border-4 border-top border-primary my-1">
                                                <div class="d-flex justify-content-between">
                                                    <div class="justify-content-start align-conter-center">
                                                        <p class="text-muted m-0">DUI</p>
                                                    </div>
                                                    <div class="justify-content-end align-conter-center">
                                                            <a class="btn btn-outline-primary"
                                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                                target="_blank">
                                                                 <i class="fas fa-eye"></i>
                                                            </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($data_req->TITU_NITADJUNTO))
                                        <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                            <div class="card p-2">
                                                <h5 class="title m-0">NIT TITULAR</h5>
                                                <hr class="bg-danger border-4 border-top border-primary my-1">
                                                <div class="d-flex justify-content-between">
                                                    <div class="justify-content-start align-conter-center">
                                                        <p class="text-muted m-0">NIT</p>
                                                    </div>
                                                    <div class="justify-content-end align-conter-center">
                                                        <a class="btn btn-outline-primary "
                                                            href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_NITADJUNTO", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                            target="_blank">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($data_req->TITU_ADJUNTO_PASAPORTE))
                                        <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                            <div class="card p-2">
                                                <h5 class="title m-0">PASAPORTE TITULAR</h5>
                                                <hr class="bg-danger border-4 border-top border-primary my-1">
                                                <div class="d-flex justify-content-between">
                                                    <div class="justify-content-start align-conter-center">
                                                        <p class="text-muted m-0">PASAPORTE</p>
                                                    </div>
                                                    <div class="justify-content-end align-conter-center">
                                                        <a class="btn btn-outline-primary "
                                                            href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_PASAPORTE", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                            target="_blank">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($data_req->TITU_ADJUNTO_ESCRITURA))
                                        <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                            <div class="card p-2">
                                                <h5 class="title m-0">ESCRITURA TITULAR</h5>
                                                <hr class="bg-danger border-4 border-top border-primary my-1">
                                                <div class="d-flex justify-content-between">
                                                    <div class="justify-content-start align-conter-center">
                                                        <p class="text-muted m-0">ESCRITURA</p>
                                                    </div>
                                                    <div class="justify-content-end align-conter-center">
                                                        <a class="btn btn-outline-primary "
                                                            href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_ESCRITURA", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                            target="_blank">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($data_req->TITU_MODIFICACION))
                                        <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                            <div class="card p-2">
                                                <h5 class="title m-0">MODIFICACION TITULAR</h5>
                                                <hr class="bg-danger border-4 border-top border-primary my-1">
                                                <div class="d-flex justify-content-between">
                                                    <div class="justify-content-start align-conter-center">
                                                        <p class="text-muted m-0">ADJUNTO</p>
                                                    </div>
                                                    <div class="justify-content-end align-conter-center">
                                                        <a class="btn btn-outline-primary "
                                                            href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                            target="_blank">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @foreach ($Contactos as $item)
                                        @if (isset($item->TITD_ADJUNTO_DUI))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">DUI {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">DUI</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_LEYCREACION))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">LEY CREACIÓN {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">LEY CREACIÓN</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary "
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_LEYCREACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_LEYCREACION]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_NIT))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">NIT {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">NIT</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary "
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_CREDENCIAL))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">CREDENCIAL {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">CREDENCIAL</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary "
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_MODIFICACION))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">MODIFICACION {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">MODIFICACION</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary "
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_MODIFICACION]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (isset($item->TITD_AUTORIZACION))
                                            <div class="col-sm-12 col-md-6 col-xl-6 mb-2">
                                                <div class="card p-2">
                                                    <h5 class="title m-0">AUTORIZACIÓN {{ $item->TITDA_NOMBRE }}</h5>
                                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="justify-content-start align-conter-center">
                                                            <p class="text-muted m-0">AUTORIZACIÓN</p>
                                                        </div>
                                                        <div class="justify-content-end align-conter-center">
                                                            @if ($item->TEMPORAL_ID == NULL)
                                                                <a class="btn btn-outline-primary "
                                                                    href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_AUTORIZACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @else
                                                                <a class="btn btn-outline-primary"
                                                                    href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_AUTORIZACION]) }}"
                                                                    target="_blank">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>




        <x-modal>
            <x-slot name="title">Nuevo</x-slot>
            <x-slot name="mb_data">loading...</x-slot>
        </x-modal>
    @endsection
