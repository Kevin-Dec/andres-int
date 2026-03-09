@extends('layouts.template')
@section('pretittle', 'Catálogos DSH')
@section('tittle', 'Gestión de Parámetros y Normativa')

@section('content')
<div class="container-xl">

    {{-- MENÚ DE NAVEGACIÓN SUPERIOR --}}
    <div class="row mb-3">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.laboratorios') }}" class="nav-link">
                        <i class="fas fa-flask me-2"></i> Laboratorios
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="nav-link active">
                        <i class="fas fa-list me-2"></i> Parámetros
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.unidades') }}" class="nav-link">
                        <i class="fas fa-ruler me-2"></i> Unidades
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    {{-- MENSAJES DE ÉXITO/ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div>{{ session('success') }}</div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Listado de Parámetros Ambientales</h3>
        
        {{-- AQUÍ PEGAS TU CÓDIGO --}}
        <div class="card-actions">
            {{-- BOTÓN NUEVO: IR AL SIMULADOR --}}
            <a href="{{ route('admin.dsh.simulador.index') }}" class="btn btn-ghost-dark me-2">
                <i class="fas fa-calculator me-2"></i> Simulador
            </a>

            <button type="button" class="btn btn-primary" onclick="abrirModalCrear()">
                <i class="fas fa-plus me-2"></i> Nuevo Parámetro
            </button>
        </div>
        {{-- FIN DE TU CÓDIGO --}}
        
    </div>



        {{-- BUSCADOR --}}
        <div class="card-body border-bottom py-3">
            <div class="d-flex">
                <div class="text-muted">
                    Total: {{ $parametros->total() }} registros
                </div>
                <div class="ms-auto text-muted">
                    Buscar:
                    <div class="ms-2 d-inline-block">
                        <form action="{{ route('admin.dsh.catalogos.parametros') }}" method="GET">
                            <div class="input-group input-group-sm">
                                <input type="text" name="busqueda" class="form-control" value="{{ request('busqueda') }}" placeholder="Nombre del parámetro...">
                                <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                                @if(request('busqueda'))
                                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="btn btn-icon" title="Limpiar"><i class="fas fa-times"></i></a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLA PRINCIPAL --}}
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th class="w-1">ID</th>
                        <th>Nombre Técnico</th>
                        <th>Tipo</th>
                        <th>Unidad</th>
                        <th>Cobertura Configuración</th>
                        <th class="w-1">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parametros as $p)
                    <tr>
                        <td>{{ $p->id_parametro }}</td>
                        <td class="fw-bold">{{ $p->nombre }}</td>
                        <td><span class="badge bg-secondary-lt">{{ $p->tipo }}</span></td>
                        <td>{{ $p->unidad->simbolo ?? 'S/U' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                @if($p->configuraciones->count() > 0)
                                    <span class="badge bg-blue-lt" title="Reglas Base definidas">Base</span>
                                @endif
                                @if($p->reglasSectoriales->count() > 0)
                                    <span class="badge bg-purple-lt" title="Asociado a Sectores Industriales">Ind</span>
                                @endif
                                @if($p->limites->count() > 0)
                                    <span class="badge bg-green-lt" title="Tiene límites normativos">Lím</span>
                                @endif
                                @if($p->reglasReuso->count() > 0)
                                    <span class="badge bg-cyan-lt" title="Tiene reglas de Reúso">Reúso</span>
                                @endif
                                @if($p->configuraciones->count() == 0 && $p->reglasSectoriales->count() == 0 && $p->limites->count() == 0 && $p->reglasReuso->count() == 0)
                                    <span class="text-muted small">Sin configurar</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            {{-- BOTÓN DE GESTIÓN INTEGRAL --}}
                            <button class="btn btn-ghost-primary btn-sm" 
                                    onclick="abrirModalEditar(
                                        {{ json_encode($p) }}, 
                                        {{ json_encode($p->configuraciones) }},
                                        {{ json_encode($p->reglasSectoriales) }},
                                        {{ json_encode($p->limites) }},
                                        {{ json_encode($p->reglasReuso) }}
                                    )">
                                <i class="fas fa-cog me-1"></i> Gestionar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle me-2"></i> No se encontraron parámetros registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-muted">
                Mostrando <span>{{ $parametros->firstItem() }}</span> a <span>{{ $parametros->lastItem() }}</span> de <span>{{ $parametros->total() }}</span> registros
            </p>
            <div class="ms-auto pagination-wrapper">
                {{-- Mantiene la búsqueda en la paginación --}}
                {{ $parametros->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- MODAL "CABINA DE MANDO" --}}
{{-- =============================================================== --}}
<div class="modal modal-blur fade" id="modal-parametro" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="modal-titulo">Gestión de Parámetro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0">
                <div class="d-flex">
                    
                    {{-- SIDEBAR DE NAVEGACIÓN (Izquierda) --}}
                    <div class="nav flex-column nav-pills p-3 bg-white border-end" style="width: 260px; min-height: 550px;" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        
                        {{-- TAB 1: Siempre visible --}}
                        <button class="nav-link active text-start mb-1" id="tab-general-btn" data-bs-toggle="pill" data-bs-target="#tab-general" type="button">
                            <i class="fas fa-info-circle me-2"></i> 1. Definición General
                        </button>
                        
                        {{-- SEPARADOR --}}
                        <div class="hr-text my-3 text-muted small nav-avanzada" style="display:none;">Reglas de Negocio</div>
                        
                        {{-- TABS AVANZADAS --}}
                        <button class="nav-link text-start mb-1 nav-avanzada" id="tab-base-btn" data-bs-toggle="pill" data-bs-target="#tab-base" type="button" style="display:none;">
                            <i class="fas fa-cogs me-2"></i> 2. Configuración Base
                            <div class="text-muted ms-4 small" style="font-size: 0.75rem">Ordinaria vs Especial</div>
                        </button>
                        
                        <button class="nav-link text-start mb-1 nav-avanzada" id="tab-sectores-btn" data-bs-toggle="pill" data-bs-target="#tab-sectores" type="button" style="display:none;">
                            <i class="fas fa-industry me-2"></i> 3. Sectores Industriales
                            <div class="text-muted ms-4 small" style="font-size: 0.75rem">Reglas específicas</div>
                        </button>
                        
                        <button class="nav-link text-start mb-1 nav-avanzada" id="tab-limites-btn" data-bs-toggle="pill" data-bs-target="#tab-limites" type="button" style="display:none;">
                            <i class="fas fa-balance-scale me-2"></i> 4. Límites Normativos
                            <div class="text-muted ms-4 small" style="font-size: 0.75rem">Valores máximos</div>
                        </button>

                         <button class="nav-link text-start mb-1 nav-avanzada" id="tab-reuso-btn" data-bs-toggle="pill" data-bs-target="#tab-reuso" type="button" style="display:none;">
                            <i class="fas fa-recycle me-2"></i> 5. Normativa Reúso
                            <div class="text-muted ms-4 small" style="font-size: 0.75rem">Agua y Lodos</div>
                        </button>
                    </div>

                    {{-- CONTENIDO DE LAS PESTAÑAS (Derecha) --}}
                    <div class="tab-content w-100 p-4 bg-light">
                        
                        {{-- TAB 1: GENERAL --}}
                        <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                            <h3 class="mb-3">Información del Parámetro</h3>
                            <form id="form-parametro" action="" method="POST">
                                @csrf
                                <input type="hidden" name="_method" id="method-spoof" value="POST">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label required">Nombre Técnico</label>
                                        <input type="text" name="nombre" id="input-nombre" class="form-control" required placeholder="Ej. Demanda Química de Oxígeno">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label required">Clasificación</label>
                                        <select name="tipo" id="select-tipo" class="form-select" required>
                                            <option value="BASICO">Básico</option>
                                            <option value="FISICO_QUIMICO">Físico-Químico</option>
                                            <option value="ESPECIFICO">Específico</option>
                                            <option value="MICROBIOLOGICO">Microbiológico</option>
                                            <option value="BIOLOGICO">Biológico</option>
                                            <option value="TRAZA">Traza (Metales)</option>
                                            <option value="CAMPO">Medición en Campo</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label required">Unidad de Medida</label>
                                        <select name="id_unidad" id="select-unidad" class="form-select" required>
                                            @foreach($unidades as $u)
                                                <option value="{{ $u->id_unidad }}">{{ $u->nombre }} ({{ $u->simbolo }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-primary">Guardar Datos Generales</button>
                                </div>
                            </form>
                        </div>

                        {{-- TAB 2: CONFIGURACIÓN BASE --}}
                        <div class="tab-pane fade" id="tab-base" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="m-0">Configuración Base</h3>
                                <span class="badge bg-azure-lt">Pilar 2</span>
                            </div>
                            
                            <div class="alert alert-info bg-white border-info text-info small mb-3">
                                <i class="fas fa-info-circle me-1"></i> 
                                Define si este parámetro se mide de forma predeterminada en PTARs Ordinarias (Domésticas) o Especiales.
                            </div>

                            <div class="card p-3 mb-3 border-dashed bg-white">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small">Tipo PTAR</label>
                                        <select id="cfg-ptar" class="form-select form-select-sm">
                                            <option value="AMBAS">AMBAS</option>
                                            <option value="ORDINARIA">ORDINARIA</option>
                                            <option value="ESPECIAL">ESPECIAL</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Punto Monitoreo</label>
                                        <select id="cfg-punto" class="form-select form-select-sm">
                                            <option value="ENTRADA">ENTRADA (Afluente)</option>
                                            <option value="SALIDA">SALIDA (Efluente)</option>
                                            <option value="LODO">LODOS</option>
                                            <option value="RECEPTOR">MEDIO RECEPTOR</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">¿Es Obligatorio?</label>
                                        <select id="cfg-obligatorio" class="form-select form-select-sm">
                                            <option value="1">SI (Cumplimiento)</option>
                                            <option value="0">NO (Solo Reporte)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-dark btn-sm w-100" onclick="agregarConfig()">
                                            <i class="fas fa-plus me-1"></i> Agregar Regla
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive bg-white border rounded">
                                <table class="table table-sm table-vcenter card-table">
                                    <thead>
                                        <tr class="bg-secondary-lt">
                                            <th>Aplica a PTAR</th>
                                            <th>Punto</th>
                                            <th>Obligatoriedad</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-configuraciones"></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- TAB 3: SECTORES --}}
                        <div class="tab-pane fade" id="tab-sectores" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="m-0">Reglas Sectoriales</h3>
                                <span class="badge bg-purple-lt">Pilar 3</span>
                            </div>
                            
                            <p class="text-muted small mb-3">Seleccione qué industrias deben medir este parámetro obligatoriamente.</p>

                            <div class="card p-3 mb-3 border-dashed bg-white">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-6">
                                        <label class="form-label small">Sector Industrial</label>
                                        <select id="sec-id-sector" class="form-select form-select-sm">
                                            <option value="">-- Seleccione Sector --</option>
                                            @foreach($sectores as $s)
                                                <option value="{{ $s->id_sector }}">{{ $s->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Matriz de Aplicación</label>
                                        <select id="sec-aplicacion" class="form-select form-select-sm">
                                            <option value="AGUA">AGUA RESIDUAL</option>
                                            <option value="LODO">LODOS</option>
                                            <option value="RECEPTOR">MEDIO RECEPTOR</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-dark btn-sm w-100" onclick="agregarSector()">
                                            <i class="fas fa-plus me-1"></i> Asignar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive bg-white border rounded">
                                <table class="table table-sm card-table">
                                    <thead>
                                        <tr class="bg-secondary-lt">
                                            <th>Sector Industrial</th>
                                            <th>Matriz</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-sectores"></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- TAB 4: LÍMITES --}}
                        <div class="tab-pane fade" id="tab-limites" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="m-0">Límites Normativos (Motor de Reglas)</h3>
                                <span class="badge bg-green-lt">Pilar 4</span>
                            </div>

                            <div class="card p-3 mb-3 border-dashed bg-white">
                                <!-- Fila 1: Contexto de la Regla -->
                                <div class="row g-2 mb-2">
                                    <div class="col-md-3">
                                        <label class="form-label small">Matriz</label>
                                        <select id="lim-matriz" class="form-select form-select-sm">
                                            <option value="1">Agua Residual</option>
                                            <option value="2">Lodos</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Destino</label>
                                        <select id="lim-destino" class="form-select form-select-sm">
                                            <option value="1">Medio Receptor</option>
                                            <option value="2">Alcantarillado</option>
                                            <option value="3">Reúso</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Tipo PTAR</label>
                                        <select id="lim-tipo-ptar" class="form-select form-select-sm">
                                            <option value="">Aplica a Ambas</option>
                                            <option value="1">Solo Ordinaria</option>
                                            <option value="2">Solo Especial</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Sector Industrial</label>
                                        <select id="lim-sector" class="form-select form-select-sm">
                                            <option value="">Aplica a Todos</option>
                                            @foreach($sectores as $s)
                                                <option value="{{ $s->id_sector }}">{{ Str::limit($s->nombre, 25) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Fila 2: Valores y Criterios -->
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label small">Etiqueta (Opcional/Descriptiva)</label>
                                        <input type="text" id="lim-etiqueta" class="form-control form-control-sm" placeholder="Ej. RTS_TABLA2">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Criterio</label>
                                        <select id="lim-criterio" class="form-select form-select-sm">
                                            <option value="CUMPLIR_LIMITE">CUMPLIR LÍMITE</option>
                                            <option value="REPORTAR">SOLO REPORTAR</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">Min</label>
                                        <input type="number" id="lim-min" class="form-control form-control-sm" value="0" step="0.001">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">Max</label>
                                        <input type="number" id="lim-max" class="form-control form-control-sm" placeholder="--" step="0.001">
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-success btn-sm w-100" onclick="guardarLimite()"><i class="fas fa-save"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive bg-white border rounded">
                                <table class="table table-sm table-striped card-table">
                                    <thead>
                                        <tr class="bg-secondary-lt">
                                            <th>Contexto de Aplicación</th>
                                            <th>Criterio</th>
                                            <th>Rango Permitido</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-limites"></tbody>
                                </table>
                            </div>
                        </div>

                         {{-- TAB 5: REÚSO --}}
                         <div class="tab-pane fade" id="tab-reuso" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="m-0">Normativa de Reúso</h3>
                                <span class="badge bg-cyan-lt">Pilar 5</span>
                            </div>
                            
                            <div class="alert alert-info bg-white border-info text-info small mb-3">
                                <i class="fas fa-info-circle me-1"></i> 
                                Define si este parámetro es obligatorio para tipos específicos de reúso (Riego, Recreativo, Lodos, etc.).
                            </div>





                            <div class="card p-3 mb-3 border-dashed bg-white">
    <div class="row g-2 align-items-end">
        
        {{-- COLUMNA 1: TIPO DE REÚSO --}}
        <div class="col-md-6">
            <label class="form-label small">Tipo de Reúso</label>
            <select id="reu-id-tipo" class="form-select form-select-sm">
                <option value="">-- Seleccione Tipo --</option>
                @foreach($tiposReuso as $tr)
                    <option value="{{ $tr->id_tipo_reuso }}">
                        {{ $tr->nombre }} - {{ Str::limit($tr->descripcion, 40) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- COLUMNA 2: APLICACIÓN (NUEVO CAMPO) --}}
        <div class="col-md-4">
            <label class="form-label small">Aplica a Plantas:</label>
            <select id="reu-aplicacion" class="form-select form-select-sm">
                <option value="AMBAS" selected>AMBAS (Todas)</option>
                <option value="ORDINARIA">SOLO ORDINARIAS (Domésticas)</option>
                <option value="ESPECIAL">SOLO ESPECIALES (Industriales)</option>
            </select>
        </div>

        {{-- COLUMNA 3: BOTÓN --}}
        <div class="col-md-2">
            <button class="btn btn-dark btn-sm w-100" onclick="agregarReuso()">
                <i class="fas fa-plus me-1"></i> Asignar
            </button>
        </div>
    </div>
</div>




                            <div class="table-responsive bg-white border rounded">
                                <table class="table table-sm card-table">
                                    <thead>
                                        <tr class="bg-secondary-lt">
                                            <th>Tipo de Reúso Asignado</th>
                                            <th>Aplica a</th> {{-- NUEVA COLUMNA --}}
                                            <th>Descripción</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-reuso"></tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- SCRIPTS (JAVASCRIPT) --}}
{{-- =============================================================== --}}
<script>
    // --- PARCHE PARA LA PAGINACIÓN AJAX ---
    // Esto soluciona el problema de que el botón de página 2 no haga nada
    document.addEventListener("DOMContentLoaded", function() {
        var pageLinks = document.querySelectorAll('.pagination a');
        for(var i=0; i < pageLinks.length; i++){
            pageLinks[i].addEventListener('click', function(e) {
                // Si el evento original fue prevenido por jQuery, esto fuerza la navegación
                e.stopPropagation();
                window.location.href = this.href;
            }, true);
        }
    });

    // --- VARIABLES Y FUNCIONES DE LA MODAL ---
    var currentParamId = null;

    function abrirModalCrear() {
        currentParamId = null;
        limpiarModal();
        
        document.getElementById('modal-titulo').innerText = "Nuevo Parámetro (Paso 1)";
        document.getElementById('form-parametro').action = "{{ route('admin.dsh.catalogos.parametros.store') }}";
        document.getElementById('method-spoof').value = "POST";
        document.getElementById('form-parametro').reset();

        // Ocultar Tabs Avanzadas
        var advancedTabs = document.querySelectorAll('.nav-avanzada');
        for(var k=0; k<advancedTabs.length; k++) { advancedTabs[k].style.display = 'none'; }
        
        var modal = new bootstrap.Modal(document.getElementById('modal-parametro'));
        modal.show();
    }

    // Se agrega el parámetro 'reglasReuso'
    function abrirModalEditar(parametro, configs, reglasSectoriales, limites, reglasReuso) {
        currentParamId = parametro.id_parametro;
        limpiarModal();

        // Llenar datos form
        document.getElementById('input-nombre').value = parametro.nombre;
        document.getElementById('select-tipo').value = parametro.tipo;
        document.getElementById('select-unidad').value = parametro.id_unidad;
        
        var urlUpdate = "{{ route('admin.dsh.catalogos.parametros.update', ':id') }}";
        urlUpdate = urlUpdate.replace(':id', parametro.id_parametro);
        document.getElementById('form-parametro').action = urlUpdate;
        document.getElementById('method-spoof').value = "PUT";
        
        // Mostrar Tabs Avanzadas
        document.getElementById('modal-titulo').innerText = "Gestión Integral: " + parametro.nombre;
        var advancedTabs = document.querySelectorAll('.nav-avanzada');
        for(var k=0; k<advancedTabs.length; k++) { advancedTabs[k].style.display = 'block'; }

        // Renderizar Tablas
        renderConfigs(configs);
        renderSectores(reglasSectoriales);
        renderLimites(limites);
        renderReuso(reglasReuso);

        var modal = new bootstrap.Modal(document.getElementById('modal-parametro'));
        modal.show();
    }

    function limpiarModal() {
        var navLinks = document.querySelectorAll('#modal-parametro .nav-link');
        for(var i=0; i<navLinks.length; i++) { navLinks[i].classList.remove('active'); }
        var tabPanes = document.querySelectorAll('#modal-parametro .tab-pane');
        for(var j=0; j<tabPanes.length; j++) { tabPanes[j].classList.remove('show', 'active'); }

        document.getElementById('tab-general-btn').classList.add('active');
        document.getElementById('tab-general').classList.add('show', 'active');
    }

    // ==========================================================
    // TAB 2: CONFIG BASE
    // ==========================================================
    function renderConfigs(data) {
        var tbody = document.getElementById('tabla-configuraciones');
        tbody.innerHTML = '';
        if(!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted small py-2">No hay configuración base asignada.</td></tr>'; return;
        }
        data.forEach(function(item) {
            var icon = (item.es_obligatorio == 1) ? '<i class="fas fa-check text-success"></i> SI' : '<span class="text-muted">Reporte</span>';
            var row = '<tr><td><span class="badge bg-blue-lt">' + item.aplicacion_ptar + '</span></td><td>' + item.punto_monitoreo + '</td><td>' + icon + '</td><td class="text-end"><a href="#" class="text-danger" onclick="borrarConfig(' + item.id_config + ', this)"><i class="fas fa-trash-alt"></i></a></td></tr>';
            tbody.innerHTML += row;
        });
    }
    function agregarConfig() {
        if(!currentParamId) return;
        fetch("{{ route('admin.dsh.catalogos.config.store') }}", {
            method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ id_parametro: currentParamId, punto_monitoreo: document.getElementById('cfg-punto').value, aplicacion_ptar: document.getElementById('cfg-ptar').value, es_obligatorio: document.getElementById('cfg-obligatorio').value })
        }).then(function(r){return r.json()}).then(function(res){
            if(res.success) { 
                var tbody = document.getElementById('tabla-configuraciones');
                if(tbody.innerHTML.indexOf('No hay') !== -1) tbody.innerHTML = '';
                var icon = (res.data.es_obligatorio == 1) ? '<i class="fas fa-check text-success"></i> SI' : '<span class="text-muted">Reporte</span>';
                var row = '<tr><td><span class="badge bg-blue-lt">' + res.data.aplicacion_ptar + '</span></td><td>' + res.data.punto_monitoreo + '</td><td>' + icon + '</td><td class="text-end"><a href="#" class="text-danger" onclick="borrarConfig(' + res.data.id_config + ', this)"><i class="fas fa-trash-alt"></i></a></td></tr>';
                tbody.innerHTML += row;
            } else { alert(res.error || 'Error'); }
        });
    }
    function borrarConfig(id, el) {
        if(!confirm('¿Eliminar?')) return;
        var url = "{{ route('admin.dsh.catalogos.config.destroy', ':id') }}"; url = url.replace(':id', id);
        fetch(url, { method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(function() { el.closest('tr').remove(); });
    }

    // ==========================================================
    // TAB 3: SECTORES
    // ==========================================================
    function renderSectores(data) {
        var tbody = document.getElementById('tabla-sectores');
        tbody.innerHTML = '';
        if(!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted small py-2">No hay sectores asociados.</td></tr>'; return;
        }
        data.forEach(function(item) {
            var nombre = item.sector ? item.sector.nombre : ('ID ' + item.id_sector);
            var row = '<tr><td class="small">' + nombre + '</td><td><span class="badge bg-purple-lt">' + item.aplicacion + '</span></td><td class="text-end"><a href="#" class="text-danger" onclick="borrarSector(' + item.id_regla_sec + ', this)"><i class="fas fa-trash-alt"></i></a></td></tr>';
            tbody.innerHTML += row;
        });
    }
    function agregarSector() {
        var sid = document.getElementById('sec-id-sector').value;
        if(!sid || !currentParamId) { alert('Seleccione sector'); return; }
        fetch("{{ route('admin.dsh.catalogos.sector.store') }}", {
            method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ id_parametro: currentParamId, id_sector: sid, aplicacion: document.getElementById('sec-aplicacion').value })
        }).then(function(r){return r.json()}).then(function(res){
            if(res.success) {
                var tbody = document.getElementById('tabla-sectores');
                if(tbody.innerHTML.indexOf('No hay') !== -1) tbody.innerHTML = '';
                var sel = document.getElementById('sec-id-sector');
                var txt = sel.options[sel.selectedIndex].text;
                var row = '<tr><td class="small">' + txt + '</td><td><span class="badge bg-purple-lt">' + res.data.aplicacion + '</span></td><td class="text-end"><a href="#" class="text-danger" onclick="borrarSector(' + res.data.id_regla_sec + ', this)"><i class="fas fa-trash-alt"></i></a></td></tr>';
                tbody.innerHTML += row;
            } else { alert(res.error); }
        });
    }
    function borrarSector(id, el) {
        if(!confirm('¿Quitar sector?')) return;
        var url = "{{ route('admin.dsh.catalogos.sector.destroy', ':id') }}"; url = url.replace(':id', id);
        fetch(url, { method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(function() { el.closest('tr').remove(); });
    }

     // ==========================================================
    // TAB 4: LIMITES (MOTOR DE REGLAS) - VISUALMENTE MEJORADO
    // ==========================================================
    function renderLimites(data) {
        var tbody = document.getElementById('tabla-limites');
        tbody.innerHTML = '';
        
        if(!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted small py-2">No hay límites configurados.</td></tr>'; 
            return;
        }

        data.forEach(function(item) {
            // Rango y colores
            var rango = (item.criterio === 'REPORTAR') ? '<span class="text-muted italic">Solo Reportar</span>' : item.limite_min + ' a ' + (item.limite_max || '∞');
            var bgCriterio = (item.criterio === 'CUMPLIR_LIMITE') ? 'bg-danger' : 'bg-secondary';
            
            // CONSTRUCCIÓN DEL CONTEXTO (BADGES)
            var badgesHtml = '';
            
            // 1. Matriz
            badgesHtml += (item.id_matriz == 1) 
                ? '<span class="badge bg-blue-lt me-1" title="Matriz Líquida">Agua</span>' 
                : '<span class="badge bg-brown-lt me-1" title="Matriz Sólida">Lodo</span>';
            
            // 2. Destino (Receptor, Alcantarillado, Reúso)
            if (item.id_destino == 1) badgesHtml += '<span class="badge bg-indigo-lt me-1">Medio Receptor</span>';
            else if (item.id_destino == 2) badgesHtml += '<span class="badge bg-indigo-lt me-1">Alcantarillado</span>';
            else if (item.id_destino == 3) badgesHtml += '<span class="badge bg-teal-lt me-1">Reúso</span>';

            // 3. Tipo PTAR
            if(item.id_tipo_ptar == 1) badgesHtml += '<span class="badge bg-azure-lt me-1">Ordinaria</span>';
            else if(item.id_tipo_ptar == 2) badgesHtml += '<span class="badge bg-purple-lt me-1">Especial</span>';

            // 4. Sector Industrial (El que causaba confusión)
            if (item.sector) {
                // Si tiene un sector asignado, mostramos el nombre del sector
                badgesHtml += '<span class="badge bg-orange-lt me-1" title="' + item.sector.nombre + '"><i class="fas fa-industry me-1"></i> ' + item.sector.nombre.substring(0, 30) + '...</span>';
            } else if (item.id_tipo_ptar == 2) {
                // Si es Especial pero el sector es Nulo, significa que es una regla general para toda la industria
                badgesHtml += '<span class="badge bg-dark-lt me-1"><i class="fas fa-globe me-1"></i> General (Cualquier Industria)</span>';
            }

            // 5. Tipo de Reúso (Si aplica)
            if (item.id_destino == 3 && item.tipo_reuso) {
                badgesHtml += '<span class="badge bg-cyan-lt me-1"><i class="fas fa-recycle me-1"></i> ' + item.tipo_reuso.nombre + '</span>';
            }

            // ARMADO DE LA FILA
            var row = '<tr>' +
                        '<td>' +
                            '<div class="mb-1 fw-bold text-dark">' + item.etiqueta_normativa + '</div>' + 
                            '<div class="d-flex flex-wrap gap-1 mt-1">' + badgesHtml + '</div>' +
                        '</td>' +
                        '<td class="align-middle"><span class="badge ' + bgCriterio + '">' + item.criterio.replace('_', ' ') + '</span></td>' +
                        '<td class="align-middle fw-bold">' + rango + '</td>' +
                        '<td class="align-middle text-end">' +
                            '<a href="#" class="text-danger" onclick="borrarLimite(' + item.id_limite + ', this)" title="Eliminar regla">' +
                                '<i class="fas fa-trash-alt"></i>' +
                            '</a>' +
                        '</td>' +
                      '</tr>';
            
            tbody.innerHTML += row;
        });
    }


    function guardarLimite() {
        if(!currentParamId) return;
        var etiq = document.getElementById('lim-etiqueta').value || 'REGLA_GENERAL';
        
        fetch("{{ route('admin.dsh.catalogos.limite.store') }}", {
            method: 'POST', 
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ 
                id_parametro: currentParamId, 
                etiqueta_normativa: etiq, 
                criterio: document.getElementById('lim-criterio').value, 
                limite_min: document.getElementById('lim-min').value, 
                limite_max: document.getElementById('lim-max').value,
                id_matriz: document.getElementById('lim-matriz').value,
                id_destino: document.getElementById('lim-destino').value,
                id_tipo_ptar: document.getElementById('lim-tipo-ptar').value || null,
                id_sector: document.getElementById('lim-sector').value || null
            })
        }).then(function(r){return r.json()}).then(function(res){
            if(res.success) {
                // Truco para recargar la tabla de límites (añadimos al array visual o recargamos modal)
                // Para simplificar, insertamos la fila arriba
                var tbody = document.getElementById('tabla-limites');
                if(tbody.innerHTML.indexOf('No hay') !== -1) tbody.innerHTML = '';
                
                var item = res.data;
                var rango = (item.criterio === 'REPORTAR') ? 'Solo Reportar' : item.limite_min + ' a ' + (item.limite_max || '∞');
                var bg = (item.criterio === 'CUMPLIR_LIMITE') ? 'bg-danger' : 'bg-secondary';
                
                var contexto = '<span class="badge bg-green-lt me-1">Nueva Regla</span>'; // Placeholder rápido visual
                
                var row = '<tr>' +
                            '<td><div class="mb-1 fw-bold text-muted small">' + item.etiqueta_normativa + '</div>' + contexto + '</td>' +
                            '<td><span class="badge ' + bg + '">' + item.criterio.replace('_', ' ') + '</span></td>' +
                            '<td class="fw-bold">' + rango + '</td>' +
                            '<td class="text-end"><a href="#" class="text-danger" onclick="borrarLimite(' + item.id_limite + ', this)"><i class="fas fa-trash-alt"></i></a></td>' +
                          '</tr>';
                
                tbody.insertAdjacentHTML('afterbegin', row);
                document.getElementById('lim-max').value = '';
            } else {
                alert(res.error || 'Error al guardar la regla normativa.');
            }
        });
    }

    function borrarLimite(id, el) {
        if(!confirm('¿Borrar límite?')) return;
        var url = "{{ route('admin.dsh.catalogos.limite.destroy', ':id') }}"; url = url.replace(':id', id);
        fetch(url, { method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(function() { el.closest('tr').remove(); });
    }

    // ==========================================================
    // TAB 5: REÚSO (NUEVA)
    // ==========================================================
    function renderReuso(data) {
        var tbody = document.getElementById('tabla-reuso');
        tbody.innerHTML = '';
        
        if(!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted small py-2">No hay reglas de reúso asignadas.</td></tr>'; return;
        }

        data.forEach(function(item) {
            var nombre = item.tipo_reuso ? item.tipo_reuso.nombre : ('Tipo #' + item.id_tipo_reuso);
            var desc = item.tipo_reuso ? item.tipo_reuso.descripcion : '';
            
            // Lógica de etiqueta visual para la aplicación
            var aplicacionBadge = '';
            if(item.aplicacion_ptar === 'AMBAS') aplicacionBadge = '<span class="badge bg-blue-lt">Todas</span>';
            else if(item.aplicacion_ptar === 'ESPECIAL') aplicacionBadge = '<span class="badge bg-purple-lt">Solo Especiales</span>';
            else aplicacionBadge = '<span class="badge bg-secondary-lt">Solo Ordinarias</span>';

            var row = '<tr>' +
                        '<td class="fw-bold">' + nombre + '</td>' +
                        '<td>' + aplicacionBadge + '</td>' + // Nueva celda
                        '<td class="small text-muted">' + desc + '</td>' +
                        '<td class="text-end"><a href="#" class="text-danger" onclick="borrarReuso(' + item.id_regla_reuso + ', this)"><i class="fas fa-trash-alt"></i></a></td>' +
                      '</tr>';
            tbody.innerHTML += row;
        });
    }


    function agregarReuso() {
        var tipoId = document.getElementById('reu-id-tipo').value;
        var aplicacionVal = document.getElementById('reu-aplicacion').value; // Nuevo valor

        if(!tipoId || !currentParamId) { alert('Seleccione un tipo de reúso'); return; }
        
        fetch("{{ route('admin.dsh.catalogos.reuso.store') }}", {
            method: 'POST', 
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ 
                id_parametro: currentParamId, 
                id_tipo_reuso: tipoId,
                aplicacion_ptar: aplicacionVal // Enviamos el nuevo campo
            })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if(res.success) {
                var tbody = document.getElementById('tabla-reuso');
                if(tbody.innerHTML.indexOf('No hay') !== -1) tbody.innerHTML = '';
                
                // Construimos la fila manualmente para feedback inmediato (similar al render)
                var sel = document.getElementById('reu-id-tipo');
                var txt = sel.options[sel.selectedIndex].text; 
                var parts = txt.split(' - ');
                var nombre = parts[0];
                var desc = parts[1] || '';

                var aplicacionBadge = '';
                if(res.data.aplicacion_ptar === 'AMBAS') aplicacionBadge = '<span class="badge bg-blue-lt">Todas</span>';
                else if(res.data.aplicacion_ptar === 'ESPECIAL') aplicacionBadge = '<span class="badge bg-purple-lt">Solo Especiales</span>';
                else aplicacionBadge = '<span class="badge bg-secondary-lt">Solo Ordinarias</span>';

                var row = '<tr><td class="fw-bold">' + nombre + '</td><td>' + aplicacionBadge + '</td><td class="small text-muted">' + desc + '</td><td class="text-end"><a href="#" class="text-danger" onclick="borrarReuso(' + res.data.id_regla_reuso + ', this)"><i class="fas fa-trash-alt"></i></a></td></tr>';
                
                tbody.innerHTML += row;
            } else { 
                alert(res.error || 'Error al asignar reúso'); 
            }
        });
    }


    function borrarReuso(id, el) {
        if(!confirm('¿Quitar regla de reúso?')) return;
        var url = "{{ route('admin.dsh.catalogos.reuso.destroy', ':id') }}"; url = url.replace(':id', id);
        fetch(url, { method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(function() { el.closest('tr').remove(); });
    }
</script>
@endsection