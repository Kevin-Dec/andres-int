@extends('layouts.template')
@section('pretittle', 'Gestor de Firmas')
@section('tittle', 'Bandeja de Firmas Pendientes')

{{-- ========================================================== --}}
{{-- 1. ESTILOS Y SCRIPTS COMPLETOS Y UNIFICADOS --}}
{{-- ========================================================== --}}
@section('scripts')
    {{-- Dependencias --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- Estilos CSS para esta página --}}
    <style>
        .table-vcenter td, .table-vcenter th { vertical-align: middle !important; }
        .table th { font-weight: 500; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px; color: #6c757d; }
        .document-main-cell { max-width: 450px; }
        .document-name { font-weight: 500; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .document-meta { font-size: 0.85rem; color: #64748b; margin-top: 4px; }
        .document-comment { font-style: italic; cursor: pointer; text-decoration: none; color: #64748b; }
        .document-comment:hover { color: #1d4ed8; }
        .document-comment-full { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .context-cell { min-width: 150px; }
        .context-cell .badge { font-size: 0.75rem; font-weight: 600; padding: 4px 10px; border-radius: 50px; background-color: #f1f5f9; color: #475569; }
        .context-cell .time-ago { font-size: 0.8rem; color: #64748b; margin-top: 6px; display: block; white-space: nowrap; }
        .context-cell .time-ago i { margin-right: 4px; opacity: 0.7; }
        .action-btn { width: 120px; }
    </style>

    {{-- Lógica JavaScript completa --}}
    <script>
        $(document).ready(function() {
            
            const dataContainer = '#pendientes-firma-container';

            function initializePlugins() {
                // Inicializar Select2
                $('.select-filter').select2({ placeholder: 'Filtrar por tipo...', allowClear: true });
                
                // Inicializar Tooltips de Bootstrap
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    }
                });
            }
            
            initializePlugins(); // Ejecutar en la carga inicial

            function cargarDatos(url) {
                $(dataContainer).html('<div class="d-flex justify-content-center p-5"><div class="spinner-border" role="status"></div></div>');
                $.ajax({
                    url: url, type: 'GET',
                    success: function(response) {
                        $(dataContainer).html(response);
                        initializePlugins(); // Re-inicializar plugins después de la carga AJAX
                    },
                    error: function() {
                        $(dataContainer).html('<p class="text-center text-danger">Error al cargar los datos.</p>');
                    }
                });
            }

            function aplicarFiltros() {
                let tipo = $('#tipoDocumentoBuscar').val() || 0;
                let palabra = $('#buscarPendientesDeFirma').val().trim() || '';
                let url = new URL("{{ route('bandeja-firmas.ajax.buscar') }}");
                url.searchParams.append('tipo', tipo);
                url.searchParams.append('palabra', palabra);
                cargarDatos(url.href);
            }
            
            let timer;
            $(document).on('input', '#buscarPendientesDeFirma', function() { clearTimeout(timer); timer = setTimeout(aplicarFiltros, 350); });
            $(document).on('change', '#tipoDocumentoBuscar', aplicarFiltros);
            $(document).on('click', `${dataContainer} .pagination a`, function(e) { e.preventDefault(); const url = $(this).attr('href'); if (url && !$(this).parent().hasClass('disabled')) { cargarDatos(url); } });

            // ========================================================
            // ▼▼▼ MANEJADOR DEL MODAL (AHORA INCLUIDO) ▼▼▼
            // ========================================================
            $(document).on('click', '.view-full-text', function(e) {
                e.preventDefault();
                
                // Obtenemos los datos del enlace en el que se hizo clic
                var title = $(this).data('title');
                var content = $(this).data('content');
                
                // Ponemos los datos en el modal
                $('#text-viewer-modal-title').text(title);
                $('#text-viewer-modal-content').text(content);
                
                // El modal se abre automáticamente por los atributos data-bs-*, no es necesario un .modal('show')
            });
        });
    </script>
@endsection

{{-- ================================================================= --}}
{{-- CONTENIDO HTML DE LA PÁGINA --}}
{{-- ================================================================= --}}
@section('content')
<div class="container-xl">
    {{-- Tarjeta de estadísticas --}}
    <div class="row row-deck row-cards mb-4">
        <div class="col-12">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-red text-white avatar"><i class="fas fa-file-signature"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Documentos Pendientes de Firma</div>
                            <div class="text-muted">{{ $totalPendientesFirma }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjeta principal con la tabla --}}
    <div class="card">
        <div class="card-body border-bottom py-3">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label">Tipo de documento</label>
                    <select id="tipoDocumentoBuscar" class="form-select select-filter">
                        <option value="0" selected>Todos</option>
                        @foreach ($tiposDocumentos as $tipo)
                            <option value="{{ $tipo->ID_TIPO_DOCUMENTO_GOOGLE }}">{{ $tipo->TIPO_DOCUMENTO }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md">
                    <label class="form-label">Buscar</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                        <input type="text" id="buscarPendientesDeFirma" class="form-control" placeholder="Buscar por nombre o solicitante...">
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    {{-- Cambia este enlace para que apunte a la nueva ruta de "Mis Solicitudes" --}}
                    <a href="{{ route('mis-solicitudes.vista') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> &nbsp; Mis Solicitudes
                    </a>
                </div>
            </div>
        </div>

        {{-- Contenedor para las actualizaciones AJAX --}}
        <div id="pendientes-firma-container">
            @include('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_data')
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