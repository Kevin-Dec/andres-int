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
                                    










                                    {{-- ESTE ES EL BLOQUE QUE DEBES PEGAR EN LA COLUMNA DE "RESPONSABLE" --}}
<td>
    {{-- 1. EMISOR (Nombre de la Empresa / Titular) --}}
    <div class="text-secondary small text-truncate" style="max-width: 200px;">
        <i class="fas fa-building me-1"></i> 
        {{ $prog->ptar->titular->TITU_NOMBRE ?? ($prog->ptar->gestor->TITU_NOMBRE ?? 'Sin Titular') }}
    </div>

    {{-- 2. TÉCNICO REVISOR (LO NUEVO) --}}
    <div class="mt-1">
        @if($prog->revisor)
            {{-- Si hay revisor, mostramos el nombre del usuario o el alias --}}
            <span class="text-primary fw-bold small" title="Revisor Asignado">
                <i class="fas fa-user-check me-1"></i> 
                {{ $prog->revisor->usuarios->USUA_NOMBRE ?? $prog->revisor->TECN_ALIAS }}
            </span>
        @else
            {{-- Si NO hay revisor asignado --}}
            <span class="badge bg-warning-lt badge-sm">
                Sin Revisor
            </span>
        @endif
    </div>

    {{-- 3. TIEMPO (Hace X horas) --}}
    <div class="text-muted small mt-1">
        <i class="far fa-clock me-1"></i> 
        {{ \Carbon\Carbon::parse($prog->fecha_presentacion)->diffForHumans() }}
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
                   {{ $pendientesProgramacion->withQueryString()->links('pagination.simple-dsh') }}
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
             {{-- COLUMNA 2: ASIGNACIÓN ANUAL --}}
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom">
                    <h3 class="card-title text-orange">
                        <i class="fas fa-clipboard-list me-2"></i> Asignación Anual ({{ date('Y') }})
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter table-hover">
                        <thead>
                            <tr>
                                <th>Técnico</th>
                                <th class="text-center">Total</th>
                                <th>Estado</th>
                                <th></th> {{-- Columna para botón --}}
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
                                                <div class="font-weight-medium text-truncate" style="max-width: 100px;">{{ $tec->TECN_ALIAS }}</div>
                                                <div class="text-muted small" style="font-size: 0.7rem;">{{ ucfirst(strtolower($tec->dsh_tipo_asignacion)) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-orange-lt">{{ $tec->total }}</span>
                                    </td>
                                    <td style="width: 35%">
                                        {{-- Barra de Progreso Completa --}}
                                        <div class="progress progress-sm mt-1 mb-1">
                                            @php $total = $tec->total ?: 1; @endphp
                                            <div class="progress-bar bg-success" style="width: {{ ($tec->aprobadas/$total)*100 }}%" title="Aprobadas"></div>
                                            <div class="progress-bar bg-warning" style="width: {{ ($tec->observadas/$total)*100 }}%" title="Observadas"></div>
                                            <div class="progress-bar bg-info" style="width: {{ ($tec->pendientes/$total)*100 }}%" title="Enviadas"></div>
                                            <div class="progress-bar bg-secondary" style="width: {{ ($tec->borradores/$total)*100 }}%" title="Borradores"></div>
                                        </div>
                                        
                                        {{-- Leyenda Numérica --}}
                                        <div class="d-flex justify-content-between small text-muted" style="font-size: 0.7rem;">
                                            <span title="Aprobadas"><i class="fas fa-check text-success"></i> {{ $tec->aprobadas }}</span>
                                            <span title="Observadas"><i class="fas fa-exclamation-triangle text-warning"></i> {{ $tec->observadas }}</span>
                                            <span title="Enviadas/Pendientes"><i class="far fa-clock text-info"></i> {{ $tec->pendientes }}</span>
                                            <span title="Borradores"><i class="fas fa-pencil-alt text-secondary"></i> {{ $tec->borradores }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        {{-- Botón VER DETALLE --}}
                                        <button type="button" class="btn btn-icon btn-ghost-secondary btn-sm" 
                                                onclick="verDetalleAsignacion('{{ $tec->TECN_ID }}', '{{ $tec->TECN_ALIAS }}')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted small">Sin asignaciones.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>





    </div>

</div>



{{-- =============================================================== --}}
{{-- MODAL DETALLE DE ASIGNACIONES (CON HISTORIAL) --}}
{{-- =============================================================== --}}
<div class="modal fade" id="modalDetalleTecnico" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="fas fa-folder-open me-2 text-muted"></i>
                    Asignaciones: <span id="modalTecnicoNombre" class="fw-bold text-dark"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-0">
                {{-- Spinner de Carga --}}
                <div id="loadingModal" class="text-center py-5" style="display:none;">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted small">Cargando expediente...</div>
                </div>

                <div class="table-responsive" id="contenidoTabla" style="display:none;">
                    <table class="table table-vcenter card-table table-hover">
                        <thead class="sticky-top bg-white shadow-sm">
                            <tr>
                                <th style="width: 40px;"></th> {{-- Botón Expandir --}}
                                <th>Código</th>
                                <th>Planta</th>
                                <th>Estado</th>
                                <th>F. Presentación</th>
                            </tr>
                        </thead>
                        <tbody id="tablaAsignacionesBody">
                            {{-- Se llena dinámicamente con JS --}}
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT COMPLETO --}}
<script>
    function verDetalleAsignacion(idTecnico, nombreTecnico) {
        // 1. Inicializar Modal
        document.getElementById('modalTecnicoNombre').textContent = nombreTecnico;
        const tbody = document.getElementById('tablaAsignacionesBody');
        const loading = document.getElementById('loadingModal');
        const contenido = document.getElementById('contenidoTabla');
        
        tbody.innerHTML = ''; 
        loading.style.display = 'block'; 
        contenido.style.display = 'none';
        
        var myModal = new bootstrap.Modal(document.getElementById('modalDetalleTecnico'));
        myModal.show();

        // 2. Petición al Servidor
        fetch(`{{ route('admin.dsh.dashboard.asignaciones') }}?id_tecnico=${idTecnico}`)
            .then(response => response.json())
            .then(data => {
                loading.style.display = 'none';
                contenido.style.display = 'block';
                
                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Este técnico no tiene asignaciones activas para este año.</td></tr>';
                    return;
                }

                let html = '';
                data.forEach((item, index) => {
                    // Colores según estado
                    let color = 'secondary';
                    if(item.estado === 'APROBADO') color = 'success';
                    if(item.estado === 'OBSERVADO') color = 'danger';
                    if(item.estado === 'ENVIADO') color = 'info';
                    if(item.estado === 'BORRADOR') color = 'secondary';

                    // ID único para el acordeón
                    let rowId = `historial-${index}`;
                    // Fecha formateada
                    let fecha = item.fecha_presentacion ? new Date(item.fecha_presentacion).toLocaleDateString() : '<span class="text-muted fst-italic">Sin envío</span>';

                    // --- FILA 1: DATOS GENERALES ---
                    html += `
                        <tr>
                            <td class="text-center">
                                <button class="btn btn-icon btn-sm btn-ghost-primary" 
                                        onclick="toggleHistorial('${rowId}', this)" 
                                        title="Ver Historial de Observaciones">
                                    <i class="fas fa-chevron-right transition-icon"></i>
                                </button>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">${item.ptar?.codigo_dsh ?? 'S/C'}</div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 280px;" title="${item.ptar?.nombre_ptar}">
                                    ${item.ptar?.nombre_ptar ?? 'Sin Nombre'}
                                </div>
                            </td>
                            <td><span class="badge bg-${color}-lt">${item.estado}</span></td>
                            <td class="text-muted small">${fecha}</td>
                        </tr>
                    `;

                    // --- FILA 2: HISTORIAL (OCULTA) ---
                    html += `
                        <tr id="${rowId}" style="display: none;" class="bg-light">
                            <td colspan="5" class="p-3 border-bottom">
                                <div class="card card-sm shadow-none border">
                                    <div class="card-header py-2 bg-white">
                                        <h4 class="card-title text-muted small text-uppercase">
                                            <i class="fas fa-history me-2"></i> Bitácora de Revisiones
                                        </h4>
                                    </div>
                                    <div class="list-group list-group-flush">
                    `;

                    if (item.historial && item.historial.length > 0) {
                        item.historial.forEach(h => {
                            // Iconografía y colores del historial
                            let icon = 'circle';
                            let textClass = 'text-secondary';
                            
                            if(h.accion === 'APROBADO') { icon = 'check-circle'; textClass = 'text-success'; }
                            if(h.accion === 'OBSERVADO') { icon = 'exclamation-triangle'; textClass = 'text-danger'; }
                            if(h.accion === 'ENVIADO') { icon = 'paper-plane'; textClass = 'text-primary'; }

                            // Formato de fecha larga
                            let fechaHist = new Date(h.created_at).toLocaleString();

                            html += `
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="${textClass} fw-bold" style="font-size: 0.8rem;">
                                            <i class="fas fa-${icon} me-1"></i> ${h.accion}
                                        </span>
                                        <span class="text-muted small">${fechaHist}</span>
                                    </div>
                                    <div class="text-dark bg-white p-2 rounded border border-light" style="font-size: 0.85rem; white-space: pre-wrap;">${h.observacion_texto || '<em class="text-muted">Sin comentarios registrados.</em>'}</div>
                                </div>
                            `;
                        });
                    } else {
                        html += `
                            <div class="list-group-item text-center py-3 text-muted small">
                                <i class="far fa-comment-dots mb-1 d-block fs-3 opacity-50"></i>
                                No hay historial de revisiones disponible.
                            </div>
                        `;
                    }

                    html += `       </div>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            })
            .catch(error => {
                loading.style.display = 'none';
                console.error(error);
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Error de conexión. Intente nuevamente.</td></tr>';
            });
    }

    // Función para mostrar/ocultar con rotación de ícono
    function toggleHistorial(rowId, btn) {
        const row = document.getElementById(rowId);
        const icon = btn.querySelector('i');
        
        if (row.style.display === 'none') {
            row.style.display = 'table-row';
            // Cambiar ícono a flecha abajo
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            btn.classList.add('btn-primary'); // Resaltar botón activo
            btn.classList.remove('btn-ghost-primary');
        } else {
            row.style.display = 'none';
            // Volver ícono a flecha derecha
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-ghost-primary');
        }
    }
</script>

@endsection