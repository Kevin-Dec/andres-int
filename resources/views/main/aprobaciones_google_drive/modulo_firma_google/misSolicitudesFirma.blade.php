@extends('layouts.template')
@section('pretittle', 'Gestor de Firmas')
@section('tittle', 'Mis Solicitudes de Firma')

{{-- ========================================================== --}}
{{-- 1. SECCIÓN DE ESTILOS Y SCRIPTS (TODO UNIFICADO AQUÍ) --}}
{{-- ========================================================== --}}
@section('scripts')
    {{-- Dependencias --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- Estilos CSS para esta página --}}
    <style>
        .table-vcenter td, .table-vcenter th { vertical-align: middle !important; padding: 0.85rem 0.75rem; }
        .table th { font-weight: 500; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px; color: #6c757d; }
        .id-dates-cell .solicitud-id { font-weight: 600; color: #1e293b; font-size: 0.9rem; }
        .id-dates-cell .date-item { font-size: 0.8rem; color: #64748b; white-space: nowrap; }
        .document-details-cell { max-width: 450px; }
        .document-details-cell .document-name { font-weight: 500; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .document-details-cell .document-comment { font-size: 0.85rem; color: #6c757d; margin-top: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: pointer; text-decoration: none; display: block; }
        .document-details-cell .document-comment:hover { color: #1d4ed8; }
        .type-status-panel { display: flex; flex-direction: column; align-items: flex-start; gap: 5px; min-width: 200px; }
        .type-status-panel .year-and-type { font-size: 0.85rem; font-weight: 500; color: #475569; }
        .status-line { display: flex; align-items: center; gap: 8px; }
        .status-badge { display: inline-block; padding: 4px 10px; font-size: 0.75rem; font-weight: 600; border-radius: 50px; line-height: 1.2; }
        .progress-info { font-size: 0.8rem; font-weight: 500; color: #475569; }
        .progress-info i { opacity: 0.7; margin-right: 4px; }
        .time-ago { font-size: 0.8rem; color: #64748b; white-space: nowrap; }
        .badge-type { background-color: #f1f5f9; color: #475569; }
        .badge-status-success { background-color: #dcfce7; color: #166534; }
        .badge-status-in-progress { background-color: #dbeafe; color: #1e40af; }
        .badge-status-observed { background-color: #fef3c7; color: #92400e; }
        .badge-status-aborted { background-color: #fee2e2; color: #991b1b; }
    </style>

    {{-- Lógica JavaScript unificada --}}
    <script>
        $(document).ready(function() {
            const dataContainer = '#lista-y-paginacion-container';

            function initializePlugins() {
                $('.select-filter').select2({ placeholder: 'Filtrar por tipo...', allowClear: true });
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    // Previene reinicializaciones múltiples
                    if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    }
                });
            }
            
            initializePlugins();

            function cargarDatos(url) {
                $(dataContainer).html('<div class="d-flex justify-content-center p-5"><div class="spinner-border" role="status"></div></div>');
                $.ajax({
                    url: url, type: 'GET',
                    success: function(response) { $(dataContainer).html(response); initializePlugins(); },
                    error: function() { $(dataContainer).html('<p class="text-center text-danger">Error al cargar los datos.</p>'); }
                });
            }

            function aplicarFiltros() {
                let tipo = $('#tipoDocumentoSolicitud').val() || 0;
                let palabra = $('#buscarSolicitudesFirma').val().trim() || '';
                let url = new URL("{{ route('mis-solicitudes.ajax.buscar') }}");
                url.searchParams.append('tipo', tipo);
                url.searchParams.append('palabra', palabra);
                cargarDatos(url.href);
            }
            
            let timer;
            $(document).on('input', '#buscarSolicitudesFirma', function() { clearTimeout(timer); timer = setTimeout(aplicarFiltros, 350); });
            $(document).on('change', '#tipoDocumentoSolicitud', aplicarFiltros);
            $(document).on('click', `${dataContainer} .pagination a`, function(e) { e.preventDefault(); const url = $(this).attr('href'); if (url && !$(this).parent().hasClass('disabled')) { cargarDatos(url); } });
            
            $(document).on('click', '.view-full-text', function(e) {
                e.preventDefault();
                var title = $(this).data('title');
                var content = $(this).data('content');
                $('#text-viewer-modal-title').text(title);
                $('#text-viewer-modal-content').text(content);
            });
        });
    </script>
@endsection

@section('content')
<div class="container-xl">
    {{-- Tarjetas de estadísticas --}}
    <div class="row row-deck row-cards mb-4">
        {{-- Aquí tus 4 tarjetas de estadísticas --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-secondary text-white avatar"><i class="fas fa-file-alt"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium">Total Solicitudes</div>
                            <div class="text-muted">{{ $totalTodas }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-success text-white avatar"><i class="fas fa-check-circle"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium">Finalizados</div>
                            <div class="text-muted">{{ $totalFinalizados }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-warning text-white avatar"><i class="fas fa-exclamation-triangle"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium">Observados</div>
                            <div class="text-muted">{{ $totalObservados }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-danger text-white avatar"><i class="fas fa-times-circle"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium">Abortados</div>
                            <div class="text-muted">{{ $totalAbortados }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjeta principal con la tabla --}}
    <div class="card">
        <div class="card-body border-bottom py-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-auto mb-2 mb-md-0">
                    <select id="tipoDocumentoSolicitud" class="form-select select-filter" style="width: 220px;">
                        <option value="0" selected>Todos los tipos</option>
                        @foreach ($tiposDocumentos as $tipo)
                            <option value="{{ $tipo->ID_TIPO_DOCUMENTO_GOOGLE }}">{{ $tipo->TIPO_DOCUMENTO }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md">
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                        <input type="text" id="buscarSolicitudesFirma" class="form-control" placeholder="Buscar por nombre...">
                    </div>
                </div>
                <div class="col-12 col-md-auto mt-2 mt-md-0">
                    <div class="btn-list">
                        <a href="{{ route('google.docsParaFirma') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-file-signature"></i> &nbsp; Bandeja de Firmas
                        </a>
                        <button class="btn colorSea text-white w-100" onclick="MakeRequestData('{{route('google.solicitudFirma-modal')}}', '#bigmodal-content', true, '#bigmodal-used')">
                            <i class="fas fa-plus"></i> &nbsp; Nueva Solicitud
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenedor para las actualizaciones AJAX --}}
        <div id="lista-y-paginacion-container">
            @include('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirmaData')
        </div>
    </div>
</div>

{{-- MODAL PARA VER TEXTO COMPLETO --}}
<div class="modal fade" id="text-viewer-modal" tabindex="-1" aria-labelledby="textViewerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="text-viewer-modal-title">Detalle Completo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="text-viewer-modal-content" style="white-space: pre-wrap; word-wrap: break-word;"></p>
            </div>
        </div>
    </div>
</div>
@endsection