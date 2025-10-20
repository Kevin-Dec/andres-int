@extends('layouts.template')
@section('pretittle', 'Gestor de Firmas')
@section('tittle', 'Bandeja de Firmas Pendientes')

@section('scripts')
    {{-- Select2 para el filtro --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inicializar Select2
            $('.select-filter').select2({
                placeholder: 'Filtrar por tipo...',
                allowClear: true
            });

            // Función unificada para buscar/filtrar
            function buscarPendientes() {
                let tipoDocumento = $('#tipoDocumentoBuscar').val() || 0;
                let palabra = $('#buscarPendientesDeFirma').val() || ' '; // Usar un espacio si está vacío

                let url = `{{ route('google.docsAFirmar-buscador', [':tipo', ':palabra']) }}`;
                url = url.replace(':tipo', tipoDocumento).replace(':palabra', encodeURIComponent(palabra));
                
                MakeRequestData(url, '#pendientesFirmaList', true);
            }

            // Eventos para el buscador de texto y el filtro select
            $('#buscarPendientesDeFirma').on('input', function() {
                buscarPendientes();
            });

            $('#tipoDocumentoBuscar').on('change', function() {
                buscarPendientes();
            });
        });
    </script>
@endsection

@section('content')
<div class="container-xl">
    {{-- 1. TARJETA DE ESTADÍSTICAS --}}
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

    {{-- 2. TARJETA PRINCIPAL CON LA TABLA --}}
    <div class="card">
     {{-- ============================================================= --}}
         {{-- ============================================================= --}}
        {{-- BARRA DE HERRAMIENTAS RESPONSIVE (VERSIÓN FINAL) --}}
        {{-- ============================================================= --}}
        <div class="card-body border-bottom py-3">
            <div class="row g-2 align-items-end">
                
                {{-- Columna para el filtro (envuelto en un div) --}}
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label">Tipo de documento</label>
                    <div class="mb-0"> {{-- Div contenedor para el select --}}
                        <select id="tipoDocumentoBuscar" class="form-select select-filter">
                            <option value="0" selected>Todos</option>
                            @foreach ($tiposDocumentos as $tipo)
                                <option value="{{ $tipo->ID_TIPO_DOCUMENTO_GOOGLE }}">{{ $tipo->TIPO_DOCUMENTO }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                {{-- Columna para el buscador --}}
                <div class="col-12 col-md">
                    <label class="form-label">Buscar</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                        <input type="text" id="buscarPendientesDeFirma" class="form-control" placeholder="Buscar por nombre...">
                    </div>
                </div>

                {{-- Columna para el botón de acción --}}
                <div class="col-12 col-md-auto">
                    <a href="{{ route('google.docsSolicitudFirma') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> &nbsp; Mis Solicitudes
                    </a>
                </div>
            </div>
        </div>

        {{-- TABLA DE DATOS --}}
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th>Nombre Documento</th>
                        <th>Tipo Documento</th>
                        <th>Comentarios</th>
                        <th>Fecha Asignación</th>
                        <th>Tiempo Transcurrido</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="pendientesFirmaList">
                    @include('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_data')
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection