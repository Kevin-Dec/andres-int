@extends('layouts.template')
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
@endsection
@section('content')

    {{-- BLOQUE DE ESTILOS TEMPORAL PARA SIMULAR MODERNIZACIÓN --}}
    {{-- Estas clases deben ser añadidas al CSS global para una solución permanente --}}
    <style>
        .card {
            border-radius: 0.75rem; /* Bordes más redondeados */
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); /* Sombra sutil */
        }
        .data-label {
            font-size: 0.85em;
            color: #6c757d;
            text-transform: uppercase;
        }
        .data-value {
            font-size: 1.05em;
            font-weight: 600;
            line-height: 1.2;
        }
        /* Para simular la pastilla validado usando utilidades de Bootstrap */
        .badge.rounded-pill.bg-success-subtle {
            background-color: #d1e7dd !important; 
            color: #0f5132 !important; 
        }
    </style>

    {{-- INICIO MODAL RECHAZO (Corregido data-bs-dismiss y data-bs-target) --}}
    <div class="modal fade" id="modal-rechazo" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <x-modal-card>

                    @slot('titulo')
                        Rechazar titular.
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
                                class="btn btn-success mb-2" type="button" data-bs-dismiss="modal">
                            Guardar &nbsp; <i class="fas fa-save"></i>
                        </button>

                        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
                            Cancelar &nbsp; <i class="fas fa-times"></i>
                        </button>
                    @endslot

                </x-modal-card>
            </div>
        </div>
    </div>
    {{-- FIN MODAL RECHAZO --}}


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
                                {{-- Botón de acciones más compacto y contextual --}}
                                <button type="button" class="btn btn-icon btn-outline-dark dropdown-toggle" 
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Acciones">
                                    <i class="fas fa-cog"></i> 
                                </button>
                                <div class="dropdown-menu" style="margin: 0px;">
                                    <button type="buttton" class="dropdown-item text-success" data-toggle='tooltip'
                                        title="aprobar"
                                        onclick="MakeRequestData('{{ route('titulares.aprobar', $data_req->TITU_ID) }}',
                                            '#resultado-titular', true, '', 'POST', 3, '', true)">
                                        <i class="text-success fas fa-check"></i>&nbsp;&nbsp;Aprobar
                                    </button>

                                    <button type="button" class="dropdown-item text-danger"
                                        data-bs-toggle="modal" data-bs-target="#modal-rechazo">
                                        <i class="text-danger fas fa-times-circle"></i>&nbsp;&nbsp;Rechazar
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    {{-- Modernización del Badge de estado Validado --}}
                    <div class="col-auto ms-auto">
                        @if (isset($data_req->estado))
                        {{-- Se usa bg-success-subtle (definido en el style temporal) para un look moderno --}}
                        <h3><span class="badge rounded-pill bg-success-subtle fw-bold">{{ $data_req->estado->TITE_NOMBRE }}</span></h3>
                        @endif
                    </div>
                @endif
            </div>
        </div>


        <div class="card shadow-sm"> {{-- Aplicamos sombra a la tarjeta principal --}}
            <div class="card-body">
                <div class="row">

                    {{-- INFORMACIÓN GENERAL --}}
                    <div class="col-sm-12 col-md-6">
                        <div class="card shadow-none"> 
                            <div class="card-body px-4">

                                <div class="row mb-4">
                                    <div class="col-1 d-flex justify-content-end"><a><i class="text-center fas fa-info"></i></a></div>
                                    <div class="col-11">
                                        <h3 class="title">Información General</h3>
                                    </div>
                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                    
                                    {{-- Aplicamos nuevas clases de estilo data-label/data-value para modernizar --}}
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->TITU_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Nombre completo</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->TITU_NOMBRE_CORTO ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Nombre corto</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->tipo_titular->TIPT_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Tipo entidad</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->relacion_titular->RELT_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Relación con entidad</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->TITU_DUI ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">DUI</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->TITU_NIT ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">NIT</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->municipios->departamentos->DEPA_NOMBRE ?? $NullVal }}
                                                </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Departamento</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->municipios->MUNI_NOMBRE ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Municipio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-12">
                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <h4 class="data-value my-0 py-0">
                                                    {{ $data_req->TITU_DIRECCION ?? $NullVal }} </h4>
                                            </div>
                                            <div class="row my-0 py-0">
                                                <p class="data-label my-0 py-0">Dirección</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($data_req->TITU_RECHAZO)

                                        <div class="col-12 mt-2 p-3 bg-danger bg-opacity-10 border border-danger rounded"> 
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0 text-danger">
                                                        {{ $data_req->TITU_RECHAZO ?? '' }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Motivo de rechazo</p>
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
                            <div class="card shadow-sm">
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
                                                <span class="badge rounded-pill bg-success-subtle fw-bold">ACTUALIZACIÓN</span>
                                                @endif
                                            </div>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_NOMBRE ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Nombres</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_APELLIDO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Apellidos</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_TELEFONO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Teléfono fijo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_CELULAR ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Teléfono móvil</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_CORREO ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Correo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div hidden class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_FAX ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">Fax</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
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
                                                    <p class="data-label my-0 py-0">Tipo de Autorización</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_DUI ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">DUI</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="data-value my-0 py-0">
                                                        {{ $item->TITD_NIT ?? $NullVal }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="data-label my-0 py-0">NIT</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    {{-- DOCUMENTOS DEL TITULAR (Modernizado con list-group) --}}
                    <div class="col-sm-12 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-1 d-flex justify-content-end"><a><i class="fas fa-file-pdf text-muted"></i></a>
                                    </div>
                                    <div class="col-11">
                                        <h3 class="title">Documentos del titular</h3>
                                    </div>
                                    <hr class="bg-danger border-4 border-top border-primary my-1">
                                </div>
                                
                                <ul class="list-group list-group-flush">

                                    @if (isset($data_req->TITU_ADJUNTO_DUI))
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <i class="fas fa-id-card text-primary me-2"></i>
                                                <span class="fw-bold">DUI TITULAR</span>
                                            </div>
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                target="_blank">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </li>
                                    @endif

                                    @if (isset($data_req->TITU_NITADJUNTO))
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <i class="fas fa-passport text-primary me-2"></i>
                                                <span class="fw-bold">NIT TITULAR</span>
                                            </div>
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_NITADJUNTO", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                target="_blank">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </li>
                                    @endif

                                    @if (isset($data_req->TITU_ADJUNTO_PASAPORTE))
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <i class="fas fa-passport text-info me-2"></i>
                                                <span class="fw-bold">PASAPORTE TITULAR</span>
                                            </div>
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_PASAPORTE", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                target="_blank">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </li>
                                    @endif

                                    @if (isset($data_req->TITU_ADJUNTO_ESCRITURA))
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <i class="fas fa-file-contract text-primary me-2"></i>
                                                <span class="fw-bold">ESCRITURA TITULAR</span>
                                            </div>
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_ESCRITURA", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                target="_blank">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </li>
                                    @endif

                                    @if (isset($data_req->TITU_MODIFICACION))
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <i class="fas fa-edit text-warning me-2"></i>
                                                <span class="fw-bold">MODIFICACION TITULAR</span>
                                            </div>
                                            <a class="btn btn-sm btn-outline-secondary"
                                                href="{{ DocMigrado("$data_req->TITU_ID/$data_req->TITU_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC) }}"
                                                target="_blank">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </li>
                                    @endif

                                    @foreach ($Contactos as $item)
                                        @if (isset($item->TITD_ADJUNTO_DUI))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-id-card text-primary me-2"></i>
                                                    <span class="fw-bold">DUI {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_LEYCREACION))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-file-invoice text-info me-2"></i>
                                                    <span class="fw-bold">LEY CREACIÓN {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_LEYCREACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_LEYCREACION]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_NIT))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-id-card-alt text-primary me-2"></i>
                                                    <span class="fw-bold">NIT {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_CREDENCIAL))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-id-badge text-success me-2"></i>
                                                    <span class="fw-bold">CREDENCIAL {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($item->TITD_ADJUNTO_MODIFICACION))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-edit text-warning me-2"></i>
                                                    <span class="fw-bold">MODIFICACION {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_MODIFICACION]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif
                                        
                                        @if (isset($item->TITD_AUTORIZACION))
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                <div>
                                                    <i class="fas fa-certificate text-success me-2"></i>
                                                    <span class="fw-bold">AUTORIZACIÓN {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</span>
                                                </div>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                    @if ($item->TEMPORAL_ID == NULL)
                                                        href="{{ DocMigrado("$data_req->TITU_ID/$item->TITD_AUTORIZACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC)}}"
                                                    @else
                                                        href="{{ route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_AUTORIZACION]) }}"
                                                    @endif
                                                    target="_blank">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>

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