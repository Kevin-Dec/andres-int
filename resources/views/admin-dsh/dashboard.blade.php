@extends('layouts.template')

@section('pretittle', 'Panel de Control')
@section('tittle', 'Administración de Aguas Residuales (DSH)')

@section('content')
<div class="container-xl">

    {{-- =============================================================== --}}
    {{-- FILA 1: KPI CARDS (INDICADORES) --}}
    {{-- =============================================================== --}}
    <div class="row row-cards mb-4">
        
        {{-- CARD 1: VALIDACIÓN --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.programacion.index') }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-primary fw-bold text-uppercase">Validación</div>
                        <div class="ms-auto">
                            <span class="avatar bg-primary-lt rounded"><i class="fas fa-clipboard-check"></i></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['pendientes_programacion'] }}</div>
                        <div class="me-auto">
                            @if($stats['pendientes_programacion'] > 0)
                                <span class="text-red d-inline-flex align-items-center lh-1">Pendientes <i class="fas fa-exclamation-circle ms-1"></i></span>
                            @else
                                <span class="text-green d-inline-flex align-items-center lh-1">Al día <i class="fas fa-check ms-1"></i></span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- CARD 2: USUARIOS --}}
             {{-- CARD 2: USUARIOS --}}
        <div class="col-sm-6 col-lg-3">
            {{-- 1. Quitamos el 'href' del contenedor principal y lo volvemos un div --}}
            <div class="card h-100 border-start-lg border-start-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-warning fw-bold text-uppercase">Usuarios</div>
                        <div class="ms-auto">
                            <span class="avatar bg-warning-lt rounded"><i class="fas fa-user-plus"></i></span>
                        </div>
                    </div>
                    
                    {{-- 2. Enlace A: Al hacer clic en el número, te lleva al FILTRO (Solo ver) --}}
                    <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'solicitudes']) }}" class="text-decoration-none text-reset">
                        <div class="d-flex align-items-baseline">
                            <div class="h1 mb-0 me-2">{{ $stats['pendientes_vinculacion'] }}</div>
                            <div class="me-auto">
                                <span class="text-muted lh-1">Solicitudes</span>
                            </div>
                        </div>
                    </a>

                    {{-- 3. Enlace B: El botón ahora lleva a la pantalla de ACCIÓN (Aprobar/Rechazar) --}}
                    <div class="mt-3">
                        <a href="{{ route('admin.dsh.ptar.solicitudes') }}" class="btn btn-outline-warning w-100 btn-sm text-dark">
                            Gestionar Accesos
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD 3: HISTORIAL --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.revision.aprobadas', ['anio' => date('Y')]) }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-success">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-success fw-bold text-uppercase">Historial</div>
                        <div class="ms-auto">
                            <span class="avatar bg-success-lt rounded"><i class="fas fa-file-contract"></i></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['aprobados'] }}</div>
                        <div class="me-auto">
                            <span class="text-success lh-1">Aprobados {{ date('Y') }}</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- CARD 4: INVENTARIO --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-link card-link-pop text-decoration-none h-100 border-start-lg border-start-azure">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="subheader text-azure fw-bold text-uppercase">Inventario</div>
                        <div class="ms-auto">
                            <span class="avatar bg-azure-lt rounded"><i class="fas fa-industry"></i></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $stats['ptars_activas'] }}</div>
                        <div class="me-auto">
                            <span class="text-muted lh-1">Plantas Activas</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- =============================================================== --}}
    {{-- FILA 2: ÁREA DE TRABAJO (BANDEJA + HERRAMIENTAS) --}}
    {{-- =============================================================== --}}
    <div class="row row-cards mb-4">
        
        {{-- COLUMNA IZQUIERDA (GRANDE): BANDEJA DE ENTRADA --}}
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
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
                                        <div class="text-muted small">
                                            <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($prog->fecha_presentacion)->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td><span class="badge bg-orange-lt">Enviado</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.dsh.revision.show', $prog->id_programacion) }}" class="btn btn-primary btn-icon btn-sm" title="Revisar">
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
                                        <p class="empty-subtitle text-muted">No hay programaciones pendientes.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($pendientesProgramacion->hasPages())
                <div class="card-footer d-flex align-items-center py-2">
                    {{ $pendientesProgramacion->links() }}
                </div>
                @endif
            </div>
        </div>

        {{-- COLUMNA DERECHA (PEQUEÑA): HERRAMIENTAS --}}
        <div class="col-lg-4">
            {{-- MENÚ RÁPIDO --}}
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
                                <div class="text-muted small">Configuración general</div>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                        </div>
                    </a>
                </div>
            </div>

            {{-- RESUMEN FLUJO ANUAL --}}
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Estado del Flujo ({{ date('Y') }})</h4>
                    @php
                        $totalFlujo = $stats['pendientes_programacion'] + $stats['aprobados'] + $stats['observados'];
                        $totalFlujo = $totalFlujo ?: 1; 
                    @endphp
                    <div class="progress progress-separated mb-3">
                        <div class="progress-bar bg-primary" style="width: {{ ($stats['pendientes_programacion']/$totalFlujo)*100 }}%"></div>
                        <div class="progress-bar bg-success" style="width: {{ ($stats['aprobados']/$totalFlujo)*100 }}%"></div>
                        <div class="progress-bar bg-danger" style="width: {{ ($stats['observados']/$totalFlujo)*100 }}%"></div>
                    </div>
                    <div class="row">
                        <div class="col-auto d-flex align-items-center pe-2">
                            <span class="legend me-2 bg-primary"></span>
                            <span>Pendientes</span>
                            <span class="ms-2 text-muted small fw-bold">{{ $stats['pendientes_programacion'] }}</span>
                        </div>
                        <div class="col-auto d-flex align-items-center px-2">
                            <span class="legend me-2 bg-success"></span>
                            <span>Ok</span>
                            <span class="ms-2 text-muted small fw-bold">{{ $stats['aprobados'] }}</span>
                        </div>
                        <div class="col-auto d-flex align-items-center ps-2">
                            <span class="legend me-2 bg-danger"></span>
                            <span>Obs</span>
                            <span class="ms-2 text-muted small fw-bold">{{ $stats['observados'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =============================================================== --}}
    {{-- FILA 3: ESTADÍSTICAS DE CARGA LABORAL --}}
    {{-- =============================================================== --}}
    <div class="row row-cards">
        
        {{-- COLUMNA 1: GESTIÓN DE ACCESOS --}}
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom">
                    <h3 class="card-title text-blue">
                        <i class="fas fa-user-check me-2"></i> Gestión de Accesos ({{ date('M') }})
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter table-hover">
                        <thead>
                            <tr>
                                <th>Técnico</th>
                                <th class="text-center">Total</th>
                                <th>Aprob / Rech</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cargaVinculaciones as $tec)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center py-1">
                                            <span class="avatar avatar-xs me-2 bg-blue-lt rounded">{{ substr($tec->TECN_ALIAS, 0, 2) }}</span>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium text-truncate">{{ $tec->TECN_ALIAS }}</div>
                                                <div class="text-muted small" style="font-size: 0.7rem;">{{ ucfirst(strtolower($tec->dsh_tipo_asignacion)) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><span class="badge bg-azure-lt">{{ $tec->total }}</span></td>
                                    <td style="width: 40%">
                                        <div class="progress progress-sm mt-1 mb-1">
                                            @php $total = $tec->total ?: 1; @endphp
                                            <div class="progress-bar bg-success" style="width: {{ ($tec->aprobadas/$total)*100 }}%"></div>
                                            <div class="progress-bar bg-danger" style="width: {{ ($tec->rechazadas/$total)*100 }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted" style="font-size: 0.75rem;">
                                            <span><i class="fas fa-check text-success me-1"></i>{{ $tec->aprobadas }}</span>
                                            <span><i class="fas fa-times text-danger me-1"></i>{{ $tec->rechazadas }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted small">Sin actividad este mes.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- COLUMNA 2: ASIGNACIÓN ANUAL --}}
           {{-- COLUMNA 2: ASIGNACIÓN ANUAL --}}
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom">
                    <h3 class="card-title text-orange">
                        {{-- Título Dinámico --}}
                        <i class="fas fa-clipboard-list me-2"></i> Asignación Anual ({{ date('Y') }})
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter table-hover">
                        <thead>
                            <tr>
                                <th>Técnico</th>
                                <th class="text-center">Total</th>
                                <th>Estado (Ok / Obs / Pend)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cargaRevisiones as $tec)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center py-1">
                                            <span class="avatar avatar-xs me-2 bg-orange-lt rounded">
                                                {{ substr($tec->TECN_ALIAS, 0, 2) }}
                                            </span>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium text-truncate">{{ $tec->TECN_ALIAS }}</div>
                                                <div class="text-muted small" style="font-size: 0.7rem;">
                                                    {{ ucfirst(strtolower($tec->dsh_tipo_asignacion)) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-orange-lt">{{ $tec->total }}</span>
                                    </td>
                                    <td style="width: 40%">
                                        <div class="progress progress-sm mt-1 mb-1">
                                            @php $total = $tec->total ?: 1; @endphp
                                            {{-- Verde: Aprobadas --}}
                                            <div class="progress-bar bg-success" style="width: {{ ($tec->aprobadas/$total)*100 }}%" title="Aprobadas"></div>
                                            {{-- Naranja: Observadas --}}
                                            <div class="progress-bar bg-warning" style="width: {{ ($tec->observadas/$total)*100 }}%" title="Observadas"></div>
                                            {{-- Gris (Vacío): Pendientes --}}
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted" style="font-size: 0.75rem;">
                                            <span title="Aprobadas"><i class="fas fa-check text-success me-1"></i>{{ $tec->aprobadas }}</span>
                                            <span title="Observadas"><i class="fas fa-exclamation-triangle text-warning me-1"></i>{{ $tec->observadas }}</span>
                                            <span title="Pendientes"><i class="far fa-clock text-secondary me-1"></i>{{ $tec->pendientes }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">
                                        Sin asignaciones para el año {{ date('Y') }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

</div>
@endsection