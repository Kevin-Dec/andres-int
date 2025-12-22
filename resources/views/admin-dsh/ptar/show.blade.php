@extends('layouts.template')

@section('pretittle', 'Inventario DSH')
@section('tittle', 'Ficha Técnica de PTAR')

@section('content')
<div class="container-xl">
    
    {{-- CABECERA CON NAVEGACIÓN Y ESTADO GENERAL --}}
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Detalle de Infraestructura</div>
                <h2 class="page-title text-uppercase">{{ $ptar->nombre_ptar }}</h2>
                <div class="text-muted mt-1">
                    <i class="fas fa-barcode me-1"></i> {{ $ptar->codigo_dsh }} 
                    <span class="mx-2">|</span> 
                    <i class="fas fa-layer-group me-1"></i> {{ $ptar->nombre_tipo }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('admin.dsh.ptar.index') }}" class="btn btn-ghost-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Volver al listado
                </a>
                <a href="{{ route('admin.dsh.ptar.print', $ptar->id_ptar) }}" target="_blank" class="btn btn-primary ms-2">
    <i class="fas fa-print me-2"></i> Imprimir Ficha
</a>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        
        {{-- COLUMNA IZQUIERDA: RESUMEN Y CONTACTO --}}
        <div class="col-lg-4">
            
            {{-- TARJETA DE ESTADO Y UBICACIÓN --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label">Estado Actual</label>
                        @if($ptar->estado == 'ACTIVA')
                            <div class="alert alert-success d-flex align-items-center m-0" role="alert">
                                <i class="fas fa-check-circle me-2 fs-3"></i>
                                <div><strong>ACTIVA</strong><br><small>Planta en inventario activo</small></div>
                            </div>
                        @elseif($ptar->estado == 'INACTIVA')
                            <div class="alert alert-danger d-flex align-items-center m-0" role="alert">
                                <i class="fas fa-ban me-2 fs-3"></i>
                                <div><strong>INACTIVA / ABANDONADA</strong><br><small>Fuera de operación</small></div>
                            </div>
                        @else
                            <div class="alert alert-warning d-flex align-items-center m-0" role="alert">
                                <i class="fas fa-exclamation-triangle me-2 fs-3"></i>
                                <div><strong>{{ $ptar->estado }}</strong><br><small>Estado especial</small></div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase text-muted font-weight-bold font-size-sm">Ubicación Física</label>
                        <p class="mb-2"><i class="fas fa-map-pin text-red me-2"></i> {{ $ptar->direccion_fisica }}</p>
                        
                        @if($ptar->latitud && $ptar->longitud)
                            <div class="mt-3">
                                <a href="https://maps.google.com/?q={{ $ptar->latitud }},{{ $ptar->longitud }}" target="_blank" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-map-marked-alt me-2"></i> Ver en Google Maps
                                </a>
                                <div class="text-muted text-center mt-1 small">
                                    Lat: {{ $ptar->latitud }}, Lon: {{ $ptar->longitud }}
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light text-center text-muted">Sin coordenadas geográficas</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TARJETA DE CONTACTO --}}
            <div class="card">
                <div class="card-header bg-light">
                    <h3 class="card-title"><i class="fas fa-address-book me-2"></i> Información de Contacto</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="text-muted small">Nombre del Contacto</div>
                            <div class="fw-bold">{{ $ptar->contacto_nombre ?? 'No registrado' }}</div>
                        </li>
                        <li class="list-group-item">
                            <div class="text-muted small">Cargo</div>
                            <div>{{ $ptar->contacto_cargo ?? 'N/A' }}</div>
                        </li>
                        <li class="list-group-item">
                            <div class="text-muted small">Teléfono</div>
                            @if($ptar->contacto_telefono)
                                <a href="tel:{{ $ptar->contacto_telefono }}" class="text-body"><i class="fas fa-phone-alt me-1 text-green"></i> {{ $ptar->contacto_telefono }}</a>
                            @else
                                <span class="text-muted">No registrado</span>
                            @endif
                        </li>
                        <li class="list-group-item">
                            <div class="text-muted small">Correo Electrónico</div>
                            @if($ptar->contacto_email)
                                <a href="mailto:{{ $ptar->contacto_email }}" class="text-body"><i class="fas fa-envelope me-1 text-blue"></i> {{ Str::limit($ptar->contacto_email, 30) }}</a>
                            @else
                                <span class="text-muted">No registrado</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        {{-- COLUMNA DERECHA: INFORMACIÓN DETALLADA (TABS) --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#tabs-tecnico" class="nav-link active" data-bs-toggle="tab"><i class="fas fa-cogs me-2"></i> Datos Técnicos</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tabs-ambiental" class="nav-link" data-bs-toggle="tab"><i class="fas fa-leaf me-2"></i> Ambiental</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tabs-legal" class="nav-link" data-bs-toggle="tab"><i class="fas fa-file-contract me-2"></i> Legal / Admin</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tabs-obs" class="nav-link" data-bs-toggle="tab"><i class="fas fa-clipboard-list me-2"></i> Bitácora</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        
                        {{-- TAB 1: TÉCNICO --}}
                        <div class="tab-pane active show" id="tabs-tecnico">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Tipo de Tecnología Principal</label>
                                    <div class="form-control-plaintext fw-bold border-bottom">{{ $ptar->tipo_tecnologia ?? 'No especificada' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Estado de Funcionamiento</label>
                                    <div class="form-control-plaintext border-bottom">
                                        @if(str_contains(strtoupper($ptar->estado_funcionamiento), 'OPERANDO'))
                                            <span class="text-success"><i class="fas fa-play-circle"></i> {{ $ptar->estado_funcionamiento }}</span>
                                        @else
                                            <span class="text-secondary">{{ $ptar->estado_funcionamiento ?? 'No reportado' }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12"><hr class="my-2"></div>

                                <div class="col-md-4">
                                    <label class="form-label text-muted small">Tratamiento Primario</label>
                                    <div>{{ $ptar->tratamiento_primario ?? 'N/A' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small">Tratamiento Secundario</label>
                                    <div>{{ $ptar->tratamiento_secundario ?? 'N/A' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small">Tratamiento Terciario</label>
                                    <div>{{ $ptar->tratamiento_terciario ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 2: AMBIENTAL Y MONITOREO --}}
                        <div class="tab-pane" id="tabs-ambiental">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="card bg-azure-lt">
                                        <div class="card-body p-3">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="text-uppercase small font-weight-bold text-azure">Medio Receptor</div>
                                                    <div class="fs-3 fw-bold">{{ $ptar->nombre_medio_receptor ?? 'No determinado' }}</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="text-uppercase small font-weight-bold text-azure">Tipo Descarga</div>
                                                    <div>{{ $ptar->tipo_descarga ?? 'Continua' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Frecuencia de Muestreo</label>
                                    <div class="fw-bold">{{ $ptar->frecuencia_muestreo ?? 'No establecida' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Fecha Último Análisis</label>
                                    @if($ptar->fecha_ultimo_analisis)
                                        <div class="text-primary"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($ptar->fecha_ultimo_analisis)->format('d/m/Y') }}</div>
                                    @else
                                        <div class="text-warning">Sin registros recientes</div>
                                    @endif
                                </div>

                                <div class="col-12"><hr class="my-2"></div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Cumplimiento Normativo (RTS)</label>
                                    @if($ptar->cumple_limites)
                                        <div class="badge bg-success text-white p-2 w-100"><i class="fas fa-check-circle me-2"></i> Cumple Límites</div>
                                    @else
                                        <div class="badge bg-danger text-white p-2 w-100"><i class="fas fa-times-circle me-2"></i> No Cumple / Sin datos</div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Prácticas de Reúso</label>
                                    @if($ptar->realiza_reuso)
                                        <div class="text-success fw-bold"><i class="fas fa-recycle"></i> SÍ REALIZA REÚSO</div>
                                        <small>{{ $ptar->tipo_reuso }}</small>
                                    @else
                                        <div class="text-muted">No realiza reúso</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- TAB 3: LEGAL --}}
                        <div class="tab-pane" id="tabs-legal">
                            <table class="table table-vcenter table-striped">
                                <tbody>
                                    <tr>
                                        <td class="text-muted w-25">Titular / Operador</td>
                                        <td class="fw-bold">{{ $ptar->TITU_NOMBRE ?? $ptar->administrador_planta }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Administrador Planta</td>
                                        <td>{{ $ptar->administrador_planta ?? 'Igual al titular' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Modelo de Gestión</td>
                                        <td><span class="badge bg-secondary-lt">{{ $ptar->modelo_gestion ?? 'No especificado' }}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Permiso Ambiental</td>
                                        <td>{{ $ptar->permiso_ambiental ?? 'No registrado' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">N° DGA / NFA</td>
                                        <td>{{ $ptar->numero_dga_nfa ?? 'No registrado' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Legalidad Inmueble</td>
                                        <td><small>{{ $ptar->legalidad_inmueble ?? 'Sin datos' }}</small></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Titular Inmueble</td>
                                        <td>{{ $ptar->titular_inmueble ?? 'Sin datos' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- TAB 4: OBSERVACIONES --}}
                        <div class="tab-pane" id="tabs-obs">
                            <div class="mb-3">
                                <label class="form-label">Notas de Seguimiento y Observaciones</label>
                                <div class="form-control bg-light" style="min-height: 200px; white-space: pre-wrap;">
                                    {{ $ptar->observaciones ?? 'No hay observaciones registradas para esta planta.' }}
                                </div>
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> Esta información proviene de la última importación masiva o actualización manual.
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection