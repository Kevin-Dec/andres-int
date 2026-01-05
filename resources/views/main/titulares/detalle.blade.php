@extends('layouts.template')

@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
@endsection

@section('content')

    {{-- BLOQUE DE ESTILOS TEMPORAL --}}
    <style>
        .card {
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: none;
        }
        .data-label {
            font-size: 0.8em;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 500;
        }
        .data-value {
            font-size: 1.05em;
            font-weight: 600;
            line-height: 1.3;
        }
        .data-block {
            padding: 0.5rem 0;
        }
        .list-group-item {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        .badge.bg-success-subtle {
            background-color: #d1e7dd !important; 
            color: #0f5132 !important; 
        }
        .badge.bg-info-subtle {
            background-color: #cff4fc !important;
            color: #055160 !important;
        }
    </style>

    {{-- MODAL DE RECHAZO --}}
    <div class="modal fade" id="modal-rechazo" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <x-modal-card>
                    @slot('titulo') Rechazar titular. @endslot
                    @slot('body')
                        <form id="FormRechazo" novalidate>
                            @csrf
                            <input type="hidden" name="id" value="{{$data_req->TITU_ID}}">
                            <div class="mb-3">
                                <label class="form-label">Motivo del rechazo</label>
                                <textarea type="text" class="form-control" name="motivo" cols="30" rows="10" id="motivo" required></textarea>
                            </div>
                        </form>
                    @endslot
                    @slot('opciones')
                        <button onclick="MakeRequestData('{{ route('titulares.rechazar') }}', '#resultado-titular', true, '', 'POST', 3, '#FormRechazo', true)" class="btn btn-success mb-2" type="button" data-bs-dismiss="modal">Guardar <i class="fas fa-save ms-1"></i></button>
                        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">Cancelar <i class="fas fa-times ms-1"></i></button>
                    @endslot
                </x-modal-card>
            </div>
        </div>
    </div>

    @php
        $NullVal = 'No disponible';
        // Separa los consultores del resto de contactos para mostrarlos al final.
        // Asume que los ID 3 (Prestador de Servicios) y 4 (Consultor Ambiental) son los roles a mover.
        [$consultores, $otrosContactos] = $Contactos->partition(function ($item) {
            return in_array($item->tipo_titular_datos->TITDA_ID, [3, 4]);
        });
    @endphp
    
    <div class="container-fluid">
        {{-- 1. ENCABEZADO DE LA PÁGINA --}}
        <div class="page-header d-print-none mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-title d-flex align-items-center">
                        <button onclick="window.history.back()" class="btn btn-white btn-icon me-3" data-bs-toggle="tooltip" title="Regresar">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        Detalle del Titular
                    </h1>
                </div>
                <div class="col-auto ms-auto d-print-none" id="resultado-titular">
                    @if ($data_req->TITE_ID == 1 && in_array(28, Session::get('privilegios')))
                        <div class="btn-group">
                            <button onclick="MakeRequestData('{{ route('titulares.aprobar', $data_req->TITU_ID) }}', '#resultado-titular', true, '', 'POST', 3, '', true)" type="button" class="btn btn-success"><i class="fas fa-check me-2"></i> Aprobar</button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modal-rechazo"><i class="fas fa-times me-2"></i> Rechazar</button>
                        </div>
                    @else
                        @if (isset($data_req->estado))
                            <h3><span class="badge rounded-pill bg-success-subtle fw-bold fs-4">{{ $data_req->estado->TITE_NOMBRE }}</span></h3>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">

                @if ($data_req->TITU_RECHAZO)
                    <div class="alert alert-danger" role="alert">
                        <h4 class="alert-heading">Titular Rechazado</h4>
                        <p class="data-label mb-1">Motivo:</p>
                        <p class="mb-0">{{ $data_req->TITU_RECHAZO }}</p>
                    </div>
                @endif
                
                {{-- 2. SECCIÓN DE INFORMACIÓN DEL TITULAR --}}
                <div class="card card-body mb-5">
                    <h3 class="mb-4 d-flex align-items-center"><i class="fas fa-building me-3 text-primary"></i>Información del Titular</h3>
                    
                    <div class="row">
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->TITU_NOMBRE ?? $NullVal }}</div><div class="data-label">Nombre Completo / Razón Social</div></div>
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->TITU_NOMBRE_CORTO ?? $NullVal }}</div><div class="data-label">Nombre Corto</div></div>
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->tipo_titular->TIPT_NOMBRE ?? $NullVal }}</div><div class="data-label">Tipo Entidad</div></div>
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->relacion_titular->RELT_NOMBRE ?? $NullVal }}</div><div class="data-label">Relación con Entidad</div></div>
                        <div class="col-md-12 data-block"><div class="data-value">{{ $data_req->TITU_DIRECCION ?? $NullVal }}</div><div class="data-label">Dirección</div></div>
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->municipios->departamentos->DEPA_NOMBRE ?? $NullVal }}</div><div class="data-label">Departamento</div></div>
                        <div class="col-md-6 data-block"><div class="data-value">{{ $data_req->municipios->MUNI_NOMBRE ?? $NullVal }}</div><div class="data-label">Municipio</div></div>
                    </div>

                    <hr class="my-3">
                    <h4 class="mb-3">Documentos de Identificación</h4>
                    <ul class="list-group list-group-flush">
                        @if(isset($data_req->TITU_ADJUNTO_DUI))
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div><div class="data-value">{{ $data_req->TITU_DUI ?? 'No especificado' }}</div><div class="data-label">DUI</div></div>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a>
                        </li>
                        @endif
                        @if(isset($data_req->TITU_NITADJUNTO) || isset($data_req->TITU_NIT))
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div><div class="data-value">{{ $data_req->TITU_NIT ?? 'No especificado' }}</div><div class="data-label">NIT</div></div>
                            @if(isset($data_req->TITU_NITADJUNTO))
                            <a class="btn btn-sm btn-outline-secondary" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_NITADJUNTO", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver NIT</a>
                            @endif
                        </li>
                        @endif
                        @if (isset($data_req->TITU_ADJUNTO_PASAPORTE))
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0"><span class="data-value">Pasaporte del Titular</span><a class="btn btn-sm btn-outline-secondary" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_PASAPORTE", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                        @endif
                        @if (isset($data_req->TITU_ADJUNTO_ESCRITURA))
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0"><span class="data-value">Escritura de Constitución</span><a class="btn btn-sm btn-outline-secondary" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_ESCRITURA", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                        @endif
                        @if (isset($data_req->TITU_MODIFICACION))
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0"><span class="data-value">Modificación a Escritura</span><a class="btn btn-sm btn-outline-secondary" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                        @endif
                    </ul>
                </div>

                {{-- 3. SECCIÓN DE CONTACTOS (EXCLUYENDO CONSULTORES) --}}
                @foreach ($otrosContactos as $item)
                    @php $diferenciaDias = now()->diffInDays($item->fecha_insert); @endphp
                    <div class="card card-body mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="mb-0 d-flex align-items-center"><i class="fas fa-user-tie me-3 text-primary"></i> {{ $item->tipo_titular_datos->TITDA_NOMBRE ?? 'Contacto' }}</h3>
                            @if ($diferenciaDias <= 5 && $item->TEMPORAL_ID != NULL)
                                <span class="badge rounded-pill bg-info-subtle fw-bold">ACTUALIZACIÓN RECIENTE</span>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_NOMBRE ?? $NullVal }}</div><div class="data-label">Nombres</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_APELLIDO ?? $NullVal }}</div><div class="data-label">Apellidos</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_CORREO ?? $NullVal }}</div><div class="data-label">Correo Electrónico</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_CELULAR ?? $NullVal }}</div><div class="data-label">Teléfono Móvil</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_TELEFONO ?? $NullVal }}</div><div class="data-label">Teléfono Fijo</div></div>
                        </div>
                        <hr class="my-3">
                        <h4 class="mb-3">Documentos de: {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</h4>
                        
                        <ul class="list-group list-group-flush">
                            @if(isset($item->TITD_ADJUNTO_DUI))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>DUI: <span class="fw-bold">{{ $item->TITD_DUI ?? $NullVal }}</span></div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver DUI</a>
                                </li>
                            @endif
                            @if (isset($item->TITD_ADJUNTO_NIT))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>NIT: <span class="fw-bold">{{ $item->TITD_NIT ?? $NullVal }}</span></div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver NIT</a>
                                </li>
                            @endif

                            {{-- ▼▼▼ BLOQUE DE APODERADO / REPRESENTANTE ▼▼▼ --}}
                            @if (in_array($item->tipo_titular_datos->TITDA_ID, [2, 3]) && isset($item->TITD_ADJUNTO_CREDENCIAL))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-uppercase text-primary" style="font-size: 0.85em;">
                                            {{ $item->CREDENCIAL_TIPO_APODERADO ?? ($item->tipo_titular_datos->TITDA_ID == 2 ? 'Credencial de Representante' : 'Poder del Apoderado') }}
                                        </span>
                                        @if(isset($item->VIGENCIA_CREDENTIAL))
                                            <span class="text-muted small">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                Vigencia: {{ \Carbon\Carbon::parse($item->VIGENCIA_CREDENTIAL)->format('d/m/Y') }}
                                                @if(\Carbon\Carbon::parse($item->VIGENCIA_CREDENTIAL)->isPast())
                                                    <span class="badge bg-danger ms-1" style="font-size: 0.7em;">VENCIDO</span>
                                                @endif
                                            </span>
                                        @else
                                            <span class="text-muted small">Sin fecha de vigencia</span>
                                        @endif
                                    </div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a>
                                </li>
                            @endif
                            {{-- ▲▲▲ FIN BLOQUE APODERADO / REPRESENTANTE ▲▲▲ --}}

                            @if (isset($item->TITD_ADJUNTO_LEYCREACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Ley de Creación <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_LEYCREACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_LEYCREACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                            @if (isset($item->TITD_AUTORIZACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Autorización <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_AUTORIZACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_AUTORIZACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                            @if (isset($item->TITD_ADJUNTO_MODIFICACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Modificación <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_MODIFICACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                        </ul>
                    </div>
                @endforeach

                {{-- 4. SECCIÓN DEL CONSULTOR (MOSTRADA AL FINAL) --}}
                @foreach ($consultores as $item)
                    <div class="card card-body mb-4">
                        <h3 class="mb-3 d-flex align-items-center"><i class="fas fa-briefcase me-3 text-primary"></i> {{ $item->tipo_titular_datos->TITDA_NOMBRE ?? 'Consultor' }}</h3>
                        <div class="row">
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_NOMBRE ?? $NullVal }}</div><div class="data-label">Nombres</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_APELLIDO ?? $NullVal }}</div><div class="data-label">Apellidos</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_CORREO ?? $NullVal }}</div><div class="data-label">Correo Electrónico</div></div>
                            <div class="col-md-6 data-block"><div class="data-value">{{ $item->TITD_CELULAR ?? $NullVal }}</div><div class="data-label">Teléfono Móvil</div></div>
                        </div>
                        <hr class="my-3">
                        <h4 class="mb-3">Documentos de: {{ $item->tipo_titular_datos->TITDA_NOMBRE }}</h4>
                        <ul class="list-group list-group-flush">
                            @if (isset($item->TITD_ADJUNTO_DUI))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>DUI: <span class="fw-bold">{{ $item->TITD_DUI ?? $NullVal }}</span></div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver DUI</a>
                                </li>
                            @endif
                            @if (isset($item->TITD_ADJUNTO_NIT))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>NIT: <span class="fw-bold">{{ $item->TITD_NIT ?? $NullVal }}</span></div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver NIT</a>
                                </li>
                            @endif

                            {{-- ▼▼▼ BLOQUE DE APODERADO / REPRESENTANTE ▼▼▼ --}}
                            @if (in_array($item->tipo_titular_datos->TITDA_ID, [2, 3]) && isset($item->TITD_ADJUNTO_CREDENCIAL))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-uppercase text-primary" style="font-size: 0.85em;">
                                            {{ $item->CREDENCIAL_TIPO_APODERADO ?? ($item->tipo_titular_datos->TITDA_ID == 2 ? 'Credencial de Representante' : 'Poder del Apoderado') }}
                                        </span>
                                        @if(isset($item->VIGENCIA_CREDENTIAL))
                                            <span class="text-muted small">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                Vigencia: {{ \Carbon\Carbon::parse($item->VIGENCIA_CREDENTIAL)->format('d/m/Y') }}
                                                @if(\Carbon\Carbon::parse($item->VIGENCIA_CREDENTIAL)->isPast())
                                                    <span class="badge bg-danger ms-1" style="font-size: 0.7em;">VENCIDO</span>
                                                @endif
                                            </span>
                                        @else
                                            <span class="text-muted small">Sin fecha de vigencia</span>
                                        @endif
                                    </div>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a>
                                </li>
                            @endif
                            {{-- ▲▲▲ FIN BLOQUE APODERADO / REPRESENTANTE ▲▲▲ --}}

                            @if (isset($item->TITD_ADJUNTO_LEYCREACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Ley de Creación <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_LEYCREACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_LEYCREACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                            @if (isset($item->TITD_AUTORIZACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Autorización <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_AUTORIZACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_AUTORIZACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                            @if (isset($item->TITD_ADJUNTO_MODIFICACION))
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Modificación <a class="btn btn-sm btn-outline-secondary" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_MODIFICACION]) }}" target="_blank"><i class="fas fa-eye me-1"></i> Ver Documento</a></li>
                            @endif
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>

@endsection