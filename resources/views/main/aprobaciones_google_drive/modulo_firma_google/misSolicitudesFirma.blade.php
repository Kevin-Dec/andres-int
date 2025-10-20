@extends('layouts.template')
@section('pretittle', 'Gestor de Firmas')
@section('tittle', 'Mis Solicitudes de Firma')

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
            function buscarSolicitudes() {
                let tipoDocumento = $('#tipoDocumentoSolicitud').val() || 0;
                let palabra = $('#buscarSolicitudesFirma').val() || ' '; // Usar un espacio si está vacío

                let url = `{{ route('solicitud.buscador', [':tipo', ':palabra']) }}`;
                url = url.replace(':tipo', tipoDocumento).replace(':palabra', encodeURIComponent(palabra));

                // Usamos la función de AJAX que ya tienes (suponiendo que existe)
                MakeRequestData(url, '#solicitudesFirmaList', true);
            }

            // Eventos para el buscador de texto y el filtro select
            $('#buscarSolicitudesFirma').on('input', function() {
                buscarSolicitudes();
            });

            $('#tipoDocumentoSolicitud').on('change', function() {
                buscarSolicitudes();
            });
        });
    </script>
@endsection

@section('content')
<div class="container-xl">
    {{-- 1. TARJETAS DE ESTADÍSTICAS --}}
    <div class="row row-deck row-cards mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-secondary text-white avatar"><i class="fas fa-file-alt"></i></span>
                        </div>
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
                        <div class="col-auto">
                            <span class="bg-success text-white avatar"><i class="fas fa-check-circle"></i></span>
                        </div>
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
                        <div class="col-auto">
                            <span class="bg-warning text-white avatar"><i class="fas fa-exclamation-triangle"></i></span>
                        </div>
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
                        <div class="col-auto">
                            <span class="bg-danger text-white avatar"><i class="fas fa-times-circle"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Abortados</div>
                            <div class="text-muted">{{ $totalAbortados }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

     {{-- 2. TARJETA PRINCIPAL CON LA TABLA --}}
    <div class="card">
        
       {{-- ============================================================= --}}
        {{-- BARRA DE HERRAMIENTAS RESPONSIVE CON EL NUEVO BOTÓN --}}
        {{-- ============================================================= --}}
        <div class="card-body border-bottom py-3">
            <div class="row g-2 align-items-center">
                {{-- Columna para el filtro --}}
                <div class="col-12 col-md-auto mb-2 mb-md-0">
                    <select id="tipoDocumentoSolicitud" class="form-select select-filter" style="width: 220px;">
                        <option value="0" selected>Todos los tipos</option>
                        @foreach ($tiposDocumentos as $tipo)
                            <option value="{{ $tipo->ID_TIPO_DOCUMENTO_GOOGLE }}">{{ $tipo->TIPO_DOCUMENTO }}</option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Columna para el buscador --}}
                <div class="col-12 col-md">
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                        <input type="text" id="buscarSolicitudesFirma" class="form-control" placeholder="Buscar por nombre...">
                    </div>
                </div>

                {{-- Columna para los botones de acción --}}
                <div class="col-12 col-md-auto mt-2 mt-md-0">
                    <div class="btn-list">
                        {{-- BOTÓN NUEVO: Ir a la Bandeja de Firmas --}}
                        <a href="{{ route('google.docsParaFirma') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-file-signature"></i> &nbsp; Bandeja de Firmas
                        </a>

                        {{-- Botón para nueva solicitud --}}
                        <button class="btn colorSea text-white w-100" onclick="MakeRequestData('{{route('google.solicitudFirma-modal')}}', '#bigmodal-content', true, '#bigmodal-used')">
                            <i class="fas fa-plus"></i> &nbsp; Nueva Solicitud
                        </button>
                    </div>
                </div>
            </div>
        </div>


        {{-- TABLA DE DATOS --}}
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Tipo</th>
                        <th>Comentarios</th>
                        <th>Fecha Creación</th>
                        <th>Progreso</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="solicitudesFirmaList">
                    {{-- El contenido se carga vía AJAX, pero incluimos el inicial --}}
                    @include('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirmaData')
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection