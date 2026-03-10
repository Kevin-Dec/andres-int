@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Inventario de Plantas de Tratamiento')

{{-- =============================================================== --}}
{{-- 1. ESTILOS (CSS) --}}
{{-- =============================================================== --}}
@section('styles')
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    
    <style>

    /* Animación de parpadeo suave para la alerta roja */
        @keyframes pulse-red {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        .blink-animation {
            animation: pulse-red 2s infinite;
        }

            /* Contenedor del mapa local */
        #mapa-ptar { 
            height: 600px !important; 
            width: 100% !important;
            background: #e6e6e6; 
            z-index: 1;
        }

        /* CORRECCIÓN CRÍTICA PARA TABLER UI Y LEAFLET */
        .leaflet-container .leaflet-pane img,
        .leaflet-container .leaflet-tile,
        .leaflet-container img {
            max-width: none !important;
            max-height: none !important;
            width: auto !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .leaflet-pane, .leaflet-tile, .leaflet-marker-icon, .leaflet-marker-shadow, .leaflet-tile-container {
            position: absolute !important;
            left: 0;
            top: 0;
        }

        /* Ajustes Modal */
        .modal-body.p-0 { padding: 0 !important; }
    </style>
@endsection

{{-- =============================================================== --}}
{{-- 2. CONTENIDO HTML --}}
{{-- =============================================================== --}}
@section('content')
<div class="container-xl">

    {{-- ALERTAS --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-exclamation-triangle me-2"></i></div>
                <div><h4 class="alert-title">Error:</h4><ul class="mb-0 ps-3">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex"><div><i class="fas fa-check-circle me-2"></i></div><div>{{ session('success') }}</div></div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- DASHBOARD --}}
    <div class="row row-cards mb-4">
        {{-- VINCULADAS --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'vinculadas']) }}" class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'vinculadas' ? 'border-success' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-success text-white avatar"><i class="fas fa-user-check"></i></span></div>
                        <div class="col"><div class="font-weight-medium text-dark">Vinculadas</div><div class="text-muted small">Aprobadas y Activas</div></div>
                        <div class="col-auto align-self-center"><div class="h2 mb-0 text-success">{{ $stats['vinculadas'] }}</div></div>
                    </div>
                </div>
            </a>
        </div>
        {{-- SOLICITUDES --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'solicitudes']) }}" class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'solicitudes' ? 'border-warning' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-warning text-white avatar"><i class="fas fa-user-clock"></i></span></div>
                        <div class="col"><div class="font-weight-medium text-dark">Solicitudes</div><div class="text-muted small">Pendientes</div></div>
                        <div class="col-auto align-self-center"><div class="h2 mb-0 text-warning">{{ $stats['solicitudes'] }}</div></div>
                    </div>
                </div>
            </a>
        </div>
        {{-- LIBRES --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'libres']) }}" class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'libres' ? 'border-secondary' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-secondary text-white avatar"><i class="fas fa-unlink"></i></span></div>
                        <div class="col"><div class="font-weight-medium text-dark">Libres</div><div class="text-muted small">Sin Titular</div></div>
                        <div class="col-auto align-self-center"><div class="h2 mb-0 text-secondary">{{ $stats['libres'] }}</div></div>
                    </div>
                </div>
            </a>
        </div>
        {{-- TOTAL --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-sm card-link text-decoration-none shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-azure text-white avatar"><i class="fas fa-list"></i></span></div>
                        <div class="col"><div class="font-weight-medium text-dark">Total</div><div class="text-muted small">Inventario</div></div>
                        <div class="col-auto align-self-center"><div class="h2 mb-0">{{ $stats['total'] }}</div></div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- =============================================================== --}}
    {{-- PANEL DE FILTROS PARA VISOR SIMACC --}}
    {{-- =============================================================== --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-globe-americas me-2"></i> Visualizador Geográfico (SIMACC)</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label">Tipo de Planta</label>
                            <select id="sim_tipo" class="form-select">
                                <option value="">Todos</option>
                                <option value="ORDINARIA">ORDINARIA</option>
                                <option value="ESPECIAL">ESPECIAL</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Estado Físico</label>
                            <select id="sim_estado" class="form-select">
                                <option value="">Todos</option>
                                <option value="ACTIVA">ACTIVA</option>
                                <option value="INACTIVA">INACTIVA</option>
                                <option value="EN_CIERRE">EN CIERRE</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Año Presentación</label>
                            <select id="sim_anio" class="form-select">
                                <option value="">Cualquiera</option>
                                @for($i = date('Y'); $i >= 2025; $i--)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <!-- ========================================================= -->
<!-- REEMPLAZA POR ESTO (Añadimos el nuevo botón POST) -->
<!-- ========================================================= -->
<div class="col-md-2"> <!-- Reducimos de 3 a 2 para hacer espacio -->
    <label class="form-label">Estado Gestión (Prog.)</label>
    <select id="sim_estado_prog" class="form-select">
        <option value="">Cualquiera</option>
        <option value="SIN_PROGRAMACION">SIN PROGRAMACIÓN</option>
        <option value="BORRADOR">BORRADOR</option>
        <option value="ENVIADO">ENVIADO</option>
        <option value="APROBADO">APROBADO</option>
    </select>
</div>
<div class="col-md-2">
    <label class="form-label">¿Tiene Prog.?</label>
    <select id="sim_prog" class="form-select">
        <option value="">Indiferente</option>
        <option value="SI">SI (Con registro)</option>
        <option value="NO">NO (Sin registro)</option>
    </select>
</div>

<!-- ========================================================= -->
<!-- BOTÓN DESPLEGABLE PARA MAPAS SIMACC -->
<!-- ========================================================= -->
<div class="col-md-2">
    <!-- Label vacío para alinear el botón con los inputs de al lado -->
    <label class="form-label d-none d-md-block">&nbsp;</label> 
    
    <div class="dropdown">
        <button class="btn btn-success dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Abrir visualizador externo">
            <i class="fas fa-map-marked-alt me-2"></i> Ver SIMACC
        </button>
        <ul class="dropdown-menu shadow">
            <li>
                <a class="dropdown-item py-2" href="#" onclick="abrirSimacc()">
                    <i class="fas fa-water text-primary me-2"></i> Ver PTARs (Con Filtros)
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item py-2" href="#" onclick="abrirMapaSimaccPorPost('load_proyectos_sea')">
                    <i class="fas fa-draw-polygon text-danger me-2"></i> Proyectos SEA (Polígonos)
                </a>
            </li>
            <li>
                <a class="dropdown-item py-2" href="#" onclick="abrirMapaSimaccPorPost('load_puntos_sea')">
                    <i class="fas fa-map-marker-alt text-warning me-2"></i> Proyectos SEA (Puntos)
                </a>
            </li>
        </ul>
    </div>
</div>
<!-- ========================================================= -->


                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA DE DATOS --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Plantas</h3>
                    <div class="card-actions ms-auto d-flex gap-2">
                        

                        <form action="" method="GET" class="d-flex">
                            @if(request('filtro')) <input type="hidden" name="filtro" value="{{ request('filtro') }}"> @endif
                            <div class="input-icon">
                                <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Buscar..." name="busqueda" value="{{ request('busqueda') }}">
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="table-responsive">
                    

                    <table class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
            <th>Código</th>
            <th>Información PTAR</th> <!-- Columna agrupada -->
            <th>Ubicación</th>
            <th>Usuario Gestor</th>
            <th>Estado Gestión</th>
            <th class="text-end">Opciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($ptars as $ptar)
        <tr>
            <!-- COLUMNA 1: CÓDIGO Y TIPO -->
            <td>
                <span class="text-muted">{{ $ptar->codigo_dsh }}</span>
                <br>
                <span class="badge badge-sm bg-blue-lt">{{ $ptar->nombre_tipo }}</span>
            </td>

            <!-- COLUMNA 2: PTAR + TITULAR LEGAL (AGRUPADOS Y DESTACADOS) -->
<td>
    <!-- 1. Nombre de la Planta (Grande y en negrita) -->
    <div class="font-weight-bold text-dark mb-1" style="font-size: 1rem;">
        {{ Str::limit($ptar->nombre_ptar, 60) }}
    </div>

    <!-- 2. Estado del Titular Legal -->
    <div class="mt-2">
        @if($ptar->nombre_titular_legal)
            {{-- CASO: TIENE TITULAR (Estilo tarjeta suave) --}}
            <div class="p-1 px-2 rounded bg-light border d-inline-block text-secondary small">
                <i class="fas fa-building me-1 text-muted"></i>
                <strong>Titular:</strong> {{ Str::limit($ptar->nombre_titular_legal, 40) }}
            </div>
        @else
            {{-- CASO: FALTA TITULAR (Alerta Roja Visual) --}}
            <span class="badge bg-danger text-white blink-animation">
                <i class="fas fa-exclamation-triangle me-1"></i> FALTA ASIGNAR TITULAR
            </span>
        @endif
    </div>

    <!-- 3. Indicador de GPS (Sutil, si existe) -->
    @if($ptar->latitud && $ptar->longitud)
        <div class="mt-1">
            <span class="badge badge-sm bg-azure-lt" title="Georreferenciada">
                <i class="fas fa-map-marker-alt"></i> Con Coordenadas
            </span>
        </div>
    @endif
</td>

            <!-- COLUMNA 3: UBICACIÓN FÍSICA -->
            <td>
                <div class="text-wrap" style="width: 200px;">
                    {{ $ptar->direccion_fisica }}
                </div>
            </td>
            
            <!-- COLUMNA 4: GESTOR (USUARIO DEL SISTEMA) -->
            <td>
                @if($ptar->id_titular_gestiona && $ptar->estado_gestion == 'APROBADO')
                    <div class="d-flex flex-column">
                        <div class="text-success font-weight-bold" style="font-size: 0.85rem;">
                            <i class="fas fa-user-check me-1"></i> {{ Str::limit($ptar->nombre_gestor, 20) }}
                        </div>
                        <div class="small text-muted"><i class="fas fa-envelope me-1"></i> {{ $ptar->email_usuario ?? 'Sin email' }}</div>
                    </div>
                @elseif($ptar->id_titular_gestiona && $ptar->estado_gestion == 'PENDIENTE')
                    <div class="d-flex flex-column">
                        <div class="text-warning font-weight-bold">
                            <i class="fas fa-clock me-1"></i> {{ Str::limit($ptar->nombre_gestor, 20) }}
                        </div>
                        <div class="small text-muted">Solicitud Pendiente</div>
                    </div>
                @else
                    <span class="text-muted"><i class="fas fa-minus me-1"></i> Disponible</span>
                @endif
            </td>
            
            <!-- COLUMNA 5: ESTADO -->
            <td>
                @if($ptar->estado_gestion == 'APROBADO') 
                    <span class="badge bg-success-lt">APROBADO</span>
                @elseif($ptar->estado_gestion == 'PENDIENTE') 
                    <span class="badge bg-warning-lt blink">PENDIENTE</span>
                @else 
                    <span class="badge bg-secondary-lt">LIBRE</span>
                @endif
            </td>

            <!-- COLUMNA 6: OPCIONES -->
            <td class="text-end">
                <div class="btn-list flex-nowrap justify-content-end">
                    <a href="{{ route('admin.dsh.ptar.show', $ptar->id_ptar) }}" class="btn btn-icon btn-ghost-secondary btn-sm" title="Ver Detalle"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.dsh.ptar.edit', $ptar->id_ptar) }}" class="btn btn-icon btn-ghost-primary btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center py-5">No se encontraron registros.</td></tr>
        @endforelse
    </tbody>
</table>


                </div>
                
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Mostrando {{ $ptars->firstItem() }} a {{ $ptars->lastItem() }} de {{ $ptars->total() }}</p>
                    <div class="ms-auto">{{ $ptars->appends(request()->query())->links('pagination.simple-dsh') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DEL MAPA LOCAL --}}
<div class="modal modal-blur fade" id="modalMapa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Geolocalización Satelital (Vista Rápida)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="mapa-ptar"></div>
            </div>
            <div class="modal-footer">
                <div class="d-flex align-items-center me-auto">
                    <span class="badge bg-primary me-2 text-white"> <i class="fas fa-industry"></i> PTAR</span>
                    <span class="badge bg-danger ms-3 me-2 text-white"> <i class="fas fa-water"></i> Punto de Descarga</span>
                </div>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- =============================================================== --}}
{{-- 3. JAVASCRIPT (JS) --}}
{{-- =============================================================== --}}
@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // --- 1. LÓGICA PARA ABRIR SIMACC ---
    function abrirSimacc() {
        let baseUrl = "http://simacc.ambiente.gob.sv/map";
        let params = new URLSearchParams();
        params.append('load_ptars', 'true');

        let tipo = document.getElementById('sim_tipo').value;
        let estado = document.getElementById('sim_estado').value;
        let anio = document.getElementById('sim_anio').value;
        let estProg = document.getElementById('sim_estado_prog').value;
        let tieneProg = document.getElementById('sim_prog').value;

        if (tipo) params.append('f_tipo', tipo);
        if (estado) params.append('f_estado', estado);
        if (anio) params.append('f_anio', anio);
        if (estProg) params.append('f_estado_prog', estProg);
        if (tieneProg && !anio) params.append('f_prog', tieneProg);

        window.open(`${baseUrl}?${params.toString()}`, '_blank');
    }

 

    // =========================================================
// FUNCIÓN DINÁMICA PARA SERVIR DE GATILLO HACIA SIMACC
// Lanza Polígonos o Puntos dependiendo del parámetro
// =========================================================
function abrirMapaSimaccPorPost(gatillo) {
    let form = document.createElement("form");
    form.target = "_blank"; // Abre en nueva pestaña
    form.method = "POST";
    form.action = "https://simacc.ambiente.gob.sv/map"; 

    // Campo oculto dinámico (load_proyectos_sea O load_puntos_sea)
    let inputLoad = document.createElement("input");
    inputLoad.type = "hidden";
    inputLoad.name = gatillo;
    inputLoad.value = "true";
    form.appendChild(inputLoad);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}



    // --- 2. LÓGICA PARA EL MAPA LOCAL (LEAFLET) ---
    document.addEventListener("DOMContentLoaded", function() {
        const ptars = @json($ptars->items());
        const descargas = @json($puntosDescarga);
        var mapInstance = null;
        var modalElement = document.getElementById('modalMapa');

        function createMap() {
            // Reinicio Total para evitar errores de renderizado
            if (mapInstance !== null) {
                mapInstance.off();
                mapInstance.remove();
                mapInstance = null;
            }

            // Crear Mapa
            mapInstance = L.map('mapa-ptar', {
                center: [13.794185, -88.89653],
                zoom: 9,
                zoomControl: true,
                preferCanvas: true
            });

            // Capa Satelital (ESRI)
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Esri',
                maxZoom: 18
            }).addTo(mapInstance);

            // Capa Etiquetas (Opcional)
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}').addTo(mapInstance);

            // Iconos
            var iconPtar = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });

            var iconDescarga = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [18, 30], iconAnchor: [9, 30], popupAnchor: [1, -24], shadowSize: [30, 30]
            });

            var bounds = [];

            // Dibujar Puntos
            ptars.forEach(function(ptar) {
                if(ptar.latitud && ptar.longitud) {
                    var latP = parseFloat(ptar.latitud);
                    var lonP = parseFloat(ptar.longitud);

                    L.marker([latP, lonP], {icon: iconPtar}).addTo(mapInstance)
                        .bindPopup(`<b>PTAR:</b> ${ptar.nombre_ptar}`);
                    bounds.push([latP, lonP]);

                    if(descargas[ptar.id_ptar]) {
                        descargas[ptar.id_ptar].forEach(function(desc) {
                            if(desc.latitud && desc.longitud) {
                                var latD = parseFloat(desc.latitud);
                                var lonD = parseFloat(desc.longitud);
                                
                                L.marker([latD, lonD], {icon: iconDescarga}).addTo(mapInstance)
                                    .bindPopup(`<b>Descarga:</b> ${desc.nombre}`);
                                bounds.push([latD, lonD]);

                                L.polyline([[latP, lonP], [latD, lonD]], {
                                    color: 'white', weight: 2, dashArray: '5,5'
                                }).addTo(mapInstance);
                            }
                        });
                    }
                }
            });

            if(bounds.length > 0) {
                mapInstance.fitBounds(bounds, {padding: [50, 50]});
            }
        }

        // Evento Modal
        modalElement.addEventListener('shown.bs.modal', function () {
            setTimeout(createMap, 200);
        });
    });
</script>
@endsection