@extends('layouts.template')

@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
@endsection

@section('content')

    {{-- ESTILOS MODERNOS (UI/UX) --}}
    <style>
        :root {
            --color-primary: #206bc4;
            --color-rep: #4263eb;
            --color-law: #7048e8;
            --color-cons: #0ca678;
            --color-contact: #6e7687;
            --bg-surface: #f4f6fa;
        }

        .page-wrapper { background-color: var(--bg-surface); }

        /* Títulos de Sección */
        .section-divider {
            display: flex;
            align-items: center;
            margin-top: 2.5rem;
            margin-bottom: 1.5rem;
            color: #656d77;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .section-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e6e8eb;
            margin-left: 1rem;
        }
        .section-icon {
            background: #e9ecef;
            padding: 0.5rem;
            border-radius: 50%;
            margin-right: 0.75rem;
            color: #495057;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 32px;
            height: 32px;
        }

        /* Tarjetas */
        .card-modern {
            border: none;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-bottom: 1.5rem;
            overflow: hidden; 
            border-left: 5px solid transparent; 
        }
        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
        }

        /* Variantes de Borde por Tipo */
        .card-titular { border-left-color: var(--color-primary); }
        .card-rep { border-left-color: var(--color-rep); }
        .card-law { border-left-color: var(--color-law); }
        .card-cons { border-left-color: var(--color-cons); }
        .card-contact { border-left-color: var(--color-contact); }

        /* Encabezado de Tarjeta */
        .card-header-modern {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f0f2f5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
        }
        .card-title-text {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .card-role-badge {
            font-size: 0.7rem;
            text-transform: uppercase;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-left: 0.5rem;
            background-color: #f8fafc;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        /* Datos */
        .card-body-modern {
            padding: 1.5rem;
        }
        .label-modern {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #9aa0ac;
            font-weight: 600;
            margin-bottom: 0.25rem;
            letter-spacing: 0.03em;
        }
        .value-modern {
            font-size: 0.95rem;
            color: #3b4351;
            font-weight: 500;
            word-break: break-word;
        }

        /* Sección de Documentos */
        .docs-section {
            background-color: #f8fafc;
            border-top: 1px solid #f0f2f5;
            padding: 1rem 1.5rem;
        }
        .docs-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 0.75rem;
            display: block;
            text-transform: uppercase;
        }
        .doc-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .doc-item:last-child { border-bottom: none; }
        
        .doc-info { display: flex; flex-direction: column; }
        .doc-name { font-size: 0.85rem; font-weight: 600; color: #334155; }
        .doc-meta { font-size: 0.75rem; color: #94a3b8; }

        .btn-view-doc {
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-view-doc:hover {
            background-color: #e2e8f0;
            color: #1e293b;
            border-color: #94a3b8;
        }

        /* Fecha Pill */
        .date-pill {
            background-color: #f1f5f9;
            color: #64748b;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            border: 1px solid #e2e8f0;
        }
        .badge-new {
            background-color: #dbeafe;
            color: #1e40af;
            font-size: 0.65rem;
            padding: 0.15rem 0.5rem;
            border-radius: 4px;
            font-weight: 700;
            margin-left: 8px;
            letter-spacing: 0.5px;
        }
    </style>

    {{-- MODAL DE RECHAZO --}}
    <div class="modal fade" id="modal-rechazo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <x-modal-card>
                    @slot('titulo') Rechazar titular @endslot
                    @slot('body')
                        <form id="FormRechazo" novalidate>
                            @csrf
                            <input type="hidden" name="id" value="{{$data_req->TITU_ID}}">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold text-muted small text-uppercase">Motivo del rechazo</label>
                                <textarea class="form-control bg-light border-light" name="motivo" rows="5" required style="border-radius: 8px; font-size: 0.95rem;"></textarea>
                            </div>
                        </form>
                    @endslot
                    @slot('opciones')
                        <button onclick="MakeRequestData('{{ route('titulares.rechazar') }}', '#resultado-titular', true, '', 'POST', 3, '#FormRechazo', true)" class="btn btn-danger rounded-pill px-4" type="button" data-bs-dismiss="modal">Confirmar Rechazo</button>
                        <button class="btn btn-light rounded-pill px-4 ms-2" type="button" data-bs-dismiss="modal">Cancelar</button>
                    @endslot
                </x-modal-card>
            </div>
        </div>
    </div>

    @php
        // 1. FUNCIÓN PARA FORMATEAR VALORES (Arregla el problema de las etiquetas visibles)
        $formatVal = function($val) {
            if ($val) {
                return e($val); // Escapar datos del usuario por seguridad
            } else {
                return '<span class="text-muted small fst-italic">No disponible</span>'; // HTML permitido para el placeholder
            }
        };
        
        // 2. ORDENAR TODO POR FECHA (Descendente)
        $TodosOrdenados = $Contactos->sortByDesc(function($col) {
            return \Carbon\Carbon::parse($col->fecha_insert)->timestamp;
        });

        // 3. FILTRAR POR SECCIONES
        $Representantes = $TodosOrdenados->where('tipo_titular_datos.TITDA_ID', 2);
        $Apoderados     = $TodosOrdenados->where('tipo_titular_datos.TITDA_ID', 3);
        $Consultores    = $TodosOrdenados->where('tipo_titular_datos.TITDA_ID', 4);
        $ContactosGral  = $TodosOrdenados->where('tipo_titular_datos.TITDA_ID', 1);
    @endphp
    
    <div class="container-fluid py-4">
        {{-- HEADER DE PÁGINA --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <button onclick="window.history.back()" class="btn btn-white shadow-sm rounded-circle me-3" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;" data-bs-toggle="tooltip" title="Regresar">
                    <i class="fas fa-arrow-left text-muted"></i>
                </button>
                <div>
                    <h1 class="h3 fw-bold mb-0 text-dark">Detalle del Titular</h1>
                    <span class="text-muted small">Visualización completa del expediente</span>
                </div>
            </div>
            
            <div id="resultado-titular">
                @if ($data_req->TITE_ID == 1 && in_array(28, Session::get('privilegios')))
                    <div class="btn-group shadow-sm" role="group">
                        <button onclick="MakeRequestData('{{ route('titulares.aprobar', $data_req->TITU_ID) }}', '#resultado-titular', true, '', 'POST', 3, '', true)" type="button" class="btn btn-success text-white fw-bold px-4"><i class="fas fa-check-circle me-2"></i> Aprobar</button>
                        <button type="button" class="btn btn-outline-danger fw-bold px-4" data-bs-toggle="modal" data-bs-target="#modal-rechazo"><i class="fas fa-times-circle me-2"></i> Rechazar</button>
                    </div>
                @else
                    @if (isset($data_req->estado))
                        <span class="badge rounded-pill px-3 py-2 fs-6 shadow-sm" style="background-color: #e6fcf5; color: #0ca678; border: 1px solid #c3fae8;">
                            <i class="fas fa-circle me-2" style="font-size: 8px;"></i>{{ $data_req->estado->TITE_NOMBRE }}
                        </span>
                    @endif
                @endif
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">

                @if ($data_req->TITU_RECHAZO)
                    <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4 d-flex align-items-start" role="alert">
                        <i class="fas fa-exclamation-triangle mt-1 me-3 fs-4"></i>
                        <div>
                            <h4 class="alert-heading h6 fw-bold">Titular Rechazado</h4>
                            <p class="mb-0 small text-danger-emphasis">{{ $data_req->TITU_RECHAZO }}</p>
                        </div>
                    </div>
                @endif
                
                {{-- ========================================================================= --}}
                {{-- SECCION 0: DATOS DE LA ENTIDAD (TITULAR) --}}
                {{-- ========================================================================= --}}
                
                <div class="card-modern card-titular">
                    <div class="card-header-modern bg-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 text-primary">
                                <i class="fas fa-building fa-lg"></i>
                            </div>
                            <div>
                                <h3 class="card-title-text">{!! $formatVal($data_req->TITU_NOMBRE) !!}</h3>
                                <div class="text-muted small mt-1">{!! $formatVal($data_req->TITU_NOMBRE_CORTO) !!}</div>
                            </div>
                        </div>
                        <div class="date-pill">
                            <i class="far fa-calendar-check"></i>
                            {{ isset($data_req->FECHA_CREACION) ? \Carbon\Carbon::parse($data_req->FECHA_CREACION)->format('d M, Y - h:i A') : 'N/A' }}
                        </div>
                    </div>

                    <div class="card-body-modern">
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-3">
                                <div class="label-modern">Tipo Entidad</div>
                                <div class="value-modern">{!! $formatVal($data_req->tipo_titular->TIPT_NOMBRE ?? null) !!}</div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="label-modern">Relación</div>
                                <div class="value-modern">{!! $formatVal($data_req->relacion_titular->RELT_NOMBRE ?? null) !!}</div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="label-modern">Departamento</div>
                                <div class="value-modern">{!! $formatVal($data_req->municipios->departamentos->DEPA_NOMBRE ?? null) !!}</div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="label-modern">Municipio</div>
                                <div class="value-modern">{!! $formatVal($data_req->municipios->MUNI_NOMBRE ?? null) !!}</div>
                            </div>
                            <div class="col-12">
                                <div class="label-modern">Dirección</div>
                                <div class="value-modern">{!! $formatVal($data_req->TITU_DIRECCION) !!}</div>
                            </div>
                        </div>
                    </div>

                    <div class="docs-section">
                        <span class="docs-title">DOCUMENTOS DE LA ENTIDAD</span>
                        
                        @if(isset($data_req->TITU_ADJUNTO_DUI))
                        <div class="doc-item">
                            <div class="doc-info">
                                <span class="doc-name">Documento Único de Identidad (DUI)</span>
                                <span class="doc-meta">No. {{ $data_req->TITU_DUI ?? '---' }}</span>
                            </div>
                            <a class="btn-view-doc" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank">
                                <i class="far fa-eye text-primary me-1"></i> Ver
                            </a>
                        </div>
                        @endif

                        @if(isset($data_req->TITU_NITADJUNTO))
                        <div class="doc-item">
                            <div class="doc-info">
                                <span class="doc-name">NIT</span>
                                <span class="doc-meta">No. {{ $data_req->TITU_NIT ?? '---' }}</span>
                            </div>
                            <a class="btn-view-doc" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_NITADJUNTO", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank">
                                <i class="far fa-eye text-primary me-1"></i> Ver
                            </a>
                        </div>
                        @endif

                        @if (isset($data_req->TITU_ADJUNTO_PASAPORTE))
                        <div class="doc-item">
                            <div class="doc-info"><span class="doc-name">Pasaporte</span></div>
                            <a class="btn-view-doc" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_PASAPORTE", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="far fa-eye text-primary me-1"></i> Ver</a>
                        </div>
                        @endif

                        @if (isset($data_req->TITU_ADJUNTO_ESCRITURA))
                        <div class="doc-item">
                            <div class="doc-info"><span class="doc-name">Escritura de Constitución</span></div>
                            <a class="btn-view-doc" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_ADJUNTO_ESCRITURA", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye text-primary me-1"></i> Ver</a>
                        </div>
                        @endif

                        @if (isset($data_req->TITU_MODIFICACION))
                        <div class="doc-item">
                            <div class="doc-info"><span class="doc-name">Modificación a Escritura</span></div>
                            <a class="btn-view-doc" href="{{ rescue(fn() => DocMigrado("$data_req->TITU_ID/$data_req->TITU_MODIFICACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') }}" target="_blank"><i class="fas fa-eye text-primary me-1"></i> Ver</a>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ========================================================================= --}}
                {{-- SECCION 1: REPRESENTANTES LEGALES (ID 2) --}}
                {{-- ========================================================================= --}}
                @if($Representantes->count() > 0)
                    <div class="section-divider">
                        <span class="section-icon"><i class="fas fa-user-tie"></i></span> Representantes Legales
                    </div>
                    @foreach ($Representantes as $item)
                        <div class="card-modern card-rep">
                            <div class="card-header-modern">
                                <div class="d-flex align-items-center">
                                    <h3 class="card-title-text">{{ $item->TITD_NOMBRE }} {{ $item->TITD_APELLIDO }}</h3>
                                    @if(now()->diffInDays($item->fecha_insert) <= 5 && $item->TEMPORAL_ID != NULL)<span class="badge-new">NUEVO</span>@endif
                                </div>
                                <div class="date-pill"><i class="far fa-clock"></i> {{ isset($item->fecha_insert) ? \Carbon\Carbon::parse($item->fecha_insert)->format('d/m/Y') : '' }}</div>
                            </div>
                            <div class="card-body-modern">
                                <div class="row g-3">
                                    <div class="col-md-4"><div class="label-modern">Correo</div><div class="value-modern">{!! $formatVal($item->TITD_CORREO) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Celular</div><div class="value-modern">{!! $formatVal($item->TITD_CELULAR) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Teléfono</div><div class="value-modern">{!! $formatVal($item->TITD_TELEFONO) !!}</div></div>
                                </div>
                            </div>
                            <div class="docs-section">
                                <span class="docs-title">Documentos Adjuntos</span>
                                @if(isset($item->TITD_ADJUNTO_DUI))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">DUI</span><span class="doc-meta">{{ $item->TITD_DUI }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_NIT))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">NIT</span><span class="doc-meta">{{ $item->TITD_NIT }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_CREDENCIAL))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">Credencial</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}" target="_blank">Ver</a></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- ========================================================================= --}}
                {{-- SECCION 2: APODERADOS LEGALES (ID 3) --}}
                {{-- ========================================================================= --}}
                @if($Apoderados->count() > 0)
                    <div class="section-divider">
                        <span class="section-icon"><i class="fas fa-gavel"></i></span> Apoderados Legales
                    </div>
                    @foreach ($Apoderados as $item)
                        <div class="card-modern card-law">
                            <div class="card-header-modern">
                                <div class="d-flex align-items-center">
                                    <h3 class="card-title-text">{{ $item->TITD_NOMBRE }} {{ $item->TITD_APELLIDO }}</h3>
                                    @if(now()->diffInDays($item->fecha_insert) <= 5 && $item->TEMPORAL_ID != NULL)<span class="badge-new">NUEVO</span>@endif
                                </div>
                                <div class="date-pill"><i class="far fa-clock"></i> {{ isset($item->fecha_insert) ? \Carbon\Carbon::parse($item->fecha_insert)->format('d/m/Y') : '' }}</div>
                            </div>
                            <div class="card-body-modern">
                                <div class="row g-3">
                                    <div class="col-md-4"><div class="label-modern">Correo</div><div class="value-modern">{!! $formatVal($item->TITD_CORREO) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Celular</div><div class="value-modern">{!! $formatVal($item->TITD_CELULAR) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Teléfono</div><div class="value-modern">{!! $formatVal($item->TITD_TELEFONO) !!}</div></div>
                                </div>
                            </div>
                            <div class="docs-section">
                                <span class="docs-title">Documentos Adjuntos</span>
                                @if(isset($item->TITD_ADJUNTO_DUI))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">DUI</span><span class="doc-meta">{{ $item->TITD_DUI }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_NIT))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">NIT</span><span class="doc-meta">{{ $item->TITD_NIT }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_CREDENCIAL))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">Poder del Apoderado</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_CREDENCIAL", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_CREDENCIAL]) }}" target="_blank">Ver</a></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- ========================================================================= --}}
                {{-- SECCION 3: CONSULTORES AMBIENTALES (ID 4) --}}
                {{-- ========================================================================= --}}
                @if($Consultores->count() > 0)
                    <div class="section-divider">
                        <span class="section-icon"><i class="fas fa-briefcase"></i></span> Consultores Ambientales
                    </div>
                    @foreach ($Consultores as $item)
                        <div class="card-modern card-cons">
                            <div class="card-header-modern">
                                <div class="d-flex align-items-center">
                                    <h3 class="card-title-text">{{ $item->TITD_NOMBRE }} {{ $item->TITD_APELLIDO }}</h3>
                                    @if(now()->diffInDays($item->fecha_insert) <= 5 && $item->TEMPORAL_ID != NULL)<span class="badge-new">NUEVO</span>@endif
                                </div>
                                <div class="date-pill"><i class="far fa-clock"></i> {{ isset($item->fecha_insert) ? \Carbon\Carbon::parse($item->fecha_insert)->format('d/m/Y') : '' }}</div>
                            </div>
                            <div class="card-body-modern">
                                <div class="row g-3">
                                    <div class="col-md-4"><div class="label-modern">Correo</div><div class="value-modern">{!! $formatVal($item->TITD_CORREO) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Celular</div><div class="value-modern">{!! $formatVal($item->TITD_CELULAR) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Teléfono</div><div class="value-modern">{!! $formatVal($item->TITD_TELEFONO) !!}</div></div>
                                </div>
                            </div>
                            <div class="docs-section">
                                <span class="docs-title">Documentos Adjuntos</span>
                                @if(isset($item->TITD_ADJUNTO_DUI))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">DUI</span><span class="doc-meta">{{ $item->TITD_DUI }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_NIT))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">NIT</span><span class="doc-meta">{{ $item->TITD_NIT }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_AUTORIZACION))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">Autorización / Carnet</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_AUTORIZACION", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_AUTORIZACION]) }}" target="_blank">Ver</a></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- ========================================================================= --}}
                {{-- SECCION 4: CONTACTOS GENERALES (ID 1) --}}
                {{-- ========================================================================= --}}
                @if($ContactosGral->count() > 0)
                    <div class="section-divider">
                        <span class="section-icon"><i class="far fa-address-book"></i></span> Contactos
                    </div>
                    @foreach ($ContactosGral as $item)
                        <div class="card-modern card-contact">
                            <div class="card-header-modern">
                                <div class="d-flex align-items-center">
                                    <h3 class="card-title-text">{{ $item->TITD_NOMBRE }} {{ $item->TITD_APELLIDO }}</h3>
                                    @if(now()->diffInDays($item->fecha_insert) <= 5 && $item->TEMPORAL_ID != NULL)<span class="badge-new">NUEVO</span>@endif
                                </div>
                                <div class="date-pill"><i class="far fa-clock"></i> {{ isset($item->fecha_insert) ? \Carbon\Carbon::parse($item->fecha_insert)->format('d/m/Y') : '' }}</div>
                            </div>
                            <div class="card-body-modern">
                                <div class="row g-3">
                                    <div class="col-md-4"><div class="label-modern">Correo</div><div class="value-modern">{!! $formatVal($item->TITD_CORREO) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Celular</div><div class="value-modern">{!! $formatVal($item->TITD_CELULAR) !!}</div></div>
                                    <div class="col-md-4"><div class="label-modern">Teléfono</div><div class="value-modern">{!! $formatVal($item->TITD_TELEFONO) !!}</div></div>
                                </div>
                            </div>
                            <div class="docs-section">
                                <span class="docs-title">Documentos Adjuntos</span>
                                @if(isset($item->TITD_ADJUNTO_DUI))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">DUI</span><span class="doc-meta">{{ $item->TITD_DUI }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_DUI", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_DUI]) }}" target="_blank">Ver</a></div>
                                @endif
                                @if(isset($item->TITD_ADJUNTO_NIT))
                                <div class="doc-item"><div class="doc-info"><span class="doc-name">NIT</span><span class="doc-meta">{{ $item->TITD_NIT }}</span></div>
                                <a class="btn-view-doc" href="{{ $item->TEMPORAL_ID == NULL ? rescue(fn() => DocMigrado("$data_req->TITU_ID/$item->TITD_ADJUNTO_NIT", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular',$data_req->TITU_ITEM_VUC), '#') : route("obtener.documentosTitularesAWS", ['IdTitular'=>$data_req->TITU_ID, 'urlArchivo'=>$item->TITD_ADJUNTO_NIT]) }}" target="_blank">Ver</a></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>
    
    <x-modal><x-slot name="title">Nuevo</x-slot><x-slot name="mb_data">loading...</x-slot></x-modal>

@endsection