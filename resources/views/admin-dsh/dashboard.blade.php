@extends('layouts.template')

@section('pretittle', 'Panel de Control')
@section('tittle', 'Administración de Aguas Residuales (DSH)')

@section('content')
<div class="container-xl">

    {{-- SECCIÓN 1: SMART CARDS (KPIs + NAVEGACIÓN) --}}
    <div class="row row-cards mb-4">
        
        {{-- CARD 1: VALIDACIÓN (Alta Prioridad) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.programacion.index') }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-primary fw-bold text-uppercase">Validación</div>
                        <div class="ms-auto">
                            <span class="avatar bg-primary-lt rounded">
                                <i class="fas fa-clipboard-check"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['pendientes_programacion'] }}</div>
                        <div class="me-auto">
                            @if($stats['pendientes_programacion'] > 0)
                                <span class="text-red d-inline-flex align-items-center lh-1">
                                    Pendientes <i class="fas fa-exclamation-circle ms-1"></i>
                                </span>
                            @else
                                <span class="text-green d-inline-flex align-items-center lh-1">
                                    Al día <i class="fas fa-check ms-1"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="btn btn-primary w-100 btn-sm">
                            <i class="fas fa-search me-2"></i> Revisar Programaciones
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- CARD 2: VINCULACIÓN (Media Prioridad) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.solicitudes') }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-warning fw-bold text-uppercase">Usuarios</div>
                        <div class="ms-auto">
                            <span class="avatar bg-warning-lt rounded">
                                <i class="fas fa-user-plus"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['pendientes_vinculacion'] }}</div>
                        <div class="me-auto">
                            <span class="text-muted lh-1">Solicitudes</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="btn btn-outline-warning w-100 btn-sm text-dark">
                            Gestionar Accesos
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- CARD 3: HISTORIAL APROBADO (Consulta) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.revision.aprobadas', ['anio' => date('Y')]) }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-success">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-success fw-bold text-uppercase">Historial</div>
                        <div class="ms-auto">
                            <span class="avatar bg-success-lt rounded">
                                <i class="fas fa-file-contract"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['aprobados'] }}</div>
                        <div class="me-auto">
                            <span class="text-success lh-1">Aprobados {{ date('Y') }}</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="btn btn-ghost-success w-100 btn-sm">
                            Ver Cronogramas
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- CARD 4: INVENTARIO (Consulta) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-azure">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-azure fw-bold text-uppercase">Inventario</div>
                        <div class="ms-auto">
                            <span class="avatar bg-azure-lt rounded">
                                <i class="fas fa-industry"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['ptars_activas'] }}</div>
                        <div class="me-auto">
                            <span class="text-muted lh-1">Plantas Activas</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="btn btn-ghost-primary w-100 btn-sm">
                            Consultar PTARs
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- SECCIÓN 2: ÁREA DE TRABAJO --}}
    <div class="row row-cards">
        
        {{-- COLUMNA IZQUIERDA: INBOX (Lo urgente) --}}
        <div class="col-lg-8">
            <div class="card shadow-sm" style="min-height: 400px;">
                <div class="card-header border-bottom">
                    <h3 class="card-title">
                        <i class="fas fa-inbox me-2 text-muted"></i> Programaciones Recientes por Validar
                    </h3>
                    <div class="card-actions">
                        @if($stats['pendientes_programacion'] > 0)
                            <span class="status-dot status-dot-animated bg-red d-block"></span>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable table-hover">
                        <thead>
                            <tr>
                                <th>PTAR / Año</th>
                                <th>Responsable</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendientesProgramacion as $prog)
                                <tr>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            <span class="avatar me-2 bg-blue-lt rounded">{{ substr($prog->ptar->codigo_dsh, -3) }}</span>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium text-truncate" style="max-width: 250px;">
                                                    {{ $prog->ptar->nombre_ptar }}
                                                </div>
                                                <div class="text-muted small">Periodo: <strong>{{ $prog->anio }}</strong></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-secondary small text-truncate" style="max-width: 150px;">
                                            <i class="fas fa-user-circle me-1"></i> 
                                            {{ $prog->ptar->titular->TITU_NOMBRE ?? ($prog->ptar->gestor->TITU_NOMBRE ?? 'Sin Asignar') }}
                                        </div>
                                        <div class="text-muted small" title="{{ $prog->fecha_presentacion }}">
                                            <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($prog->fecha_presentacion)->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-orange-lt">Enviado</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.dsh.revision.show', $prog->id_programacion) }}" 
                                           class="btn btn-primary btn-icon btn-sm" aria-label="Revisar" title="Revisar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="empty-img mb-3">
                                            <i class="fas fa-clipboard-check fa-3x text-success opacity-50"></i>
                                        </div>
                                        <p class="empty-title">¡Bandeja Limpia!</p>
                                        <p class="empty-subtitle text-muted">
                                            No hay programaciones pendientes de revisión en este momento.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Paginación simple --}}
                @if($pendientesProgramacion->hasPages())
                <div class="card-footer d-flex align-items-center py-2">
                    {{ $pendientesProgramacion->links() }}
                </div>
                @endif
            </div>
        </div>

        {{-- COLUMNA DERECHA: HERRAMIENTAS Y RESUMEN --}}
        <div class="col-lg-4">
            
            {{-- Tarjeta de Herramientas Secundarias --}}
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h3 class="card-title text-muted small text-uppercase fw-bold">Herramientas</h3>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.dsh.catalogos.index') }}" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-xs bg-purple-lt me-2"><i class="fas fa-sliders-h"></i></span>
                            <div>
                                <div>Catálogos del Sistema</div>
                                <div class="text-muted small">Laboratorios, Parámetros, Unidades</div>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                        </div>
                    </a>
                    
                    {{-- Espacio para futuros reportes --}}
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-xs bg-teal-lt me-2"><i class="fas fa-chart-pie"></i></span>
                            <div>
                                <div>Reportes Generales</div>
                                <div class="text-muted small">Estadísticas globales (Próximamente)</div>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Resumen de Estado (Pequeño) --}}
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Estado del Flujo</h4>
                    <div class="progress progress-separated mb-3">
                        @php
                            $total = $stats['pendientes_programacion'] + $stats['aprobados'] + $stats['observados'];
                            $total = $total == 0 ? 1 : $total; // Evitar división por cero
                            $pctPendiente = ($stats['pendientes_programacion'] / $total) * 100;
                            $pctAprobado = ($stats['aprobados'] / $total) * 100;
                            $pctObservado = ($stats['observados'] / $total) * 100;
                        @endphp
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $pctPendiente }}%"></div>
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pctAprobado }}%"></div>
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $pctObservado }}%"></div>
                    </div>
                    <div class="row">
                        <div class="col-auto d-flex align-items-center pe-2">
                            <span class="legend me-2 bg-primary"></span>
                            <span>Pendientes</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-muted small">{{ $stats['pendientes_programacion'] }}</span>
                        </div>
                        <div class="col-auto d-flex align-items-center px-2">
                            <span class="legend me-2 bg-success"></span>
                            <span>Aprobados</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-muted small">{{ $stats['aprobados'] }}</span>
                        </div>
                        <div class="col-auto d-flex align-items-center ps-2">
                            <span class="legend me-2 bg-danger"></span>
                            <span>Observados</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-muted small">{{ $stats['observados'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection