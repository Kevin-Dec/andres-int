@extends('layouts.template')

@section('pretittle', 'Herramientas Operativas')
@section('tittle', 'Simulador de Requisitos Ambientales')

@section('content')
<div class="container-xl">
    <div class="row">
        {{-- COLUMNA IZQUIERDA: CONFIGURACIÓN --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-sliders-h me-2"></i> Configuración de PTAR</h3>
                </div>
                <div class="card-body">
                    <form id="form-simulador">
                        @csrf
                        
                        {{-- 1. TIPO DE PLANTA --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">1. Tipo de Planta (PTAR)</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="tipo_ptar" value="ORDINARIA" class="form-selectgroup-input" checked onchange="toggleSectores()">
                                    <span class="form-selectgroup-label">
                                        <i class="fas fa-home me-1"></i> Ordinaria
                                    </span>
                                </label>
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="tipo_ptar" value="ESPECIAL" class="form-selectgroup-input" onchange="toggleSectores()">
                                    <span class="form-selectgroup-label">
                                        <i class="fas fa-industry me-1"></i> Especial
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- 2. SECTORES (Solo Especial) --}}
                        <div class="mb-4" id="bloque-sectores" style="display: none;">
                            <label class="form-label fw-bold text-primary">2. Actividad Productiva</label>
                            <small class="form-hint mb-2">Seleccione los rubros industriales conectados:</small>
                            <select name="sectores[]" class="form-select" multiple size="5" style="height: 120px;">
                                @foreach($sectores as $s)
                                    <option value="{{ $s->id_sector }}">{{ $s->nombre }}</option>
                                @endforeach
                            </select>
                            <div class="form-text small">Mantenga presionado Ctrl para seleccionar varios.</div>
                        </div>

                        {{-- 3. DESTINO FINAL Y REÚSO --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">3. Destino Final y Reúso</label>
                            <div class="mb-2">
                                <!-- Opciones de Agua (Destino) -->
                                <label class="form-check">
                                    <input class="form-check-input" type="checkbox" name="destinos[]" value="RECEPTOR" checked>
                                    <span class="form-check-label">Medio Receptor (Ríos/Quebradas)</span>
                                </label>
                                <label class="form-check">
                                    <input class="form-check-input" type="checkbox" name="destinos[]" value="ALCANTARILLADO">
                                    <span class="form-check-label">Alcantarillado Sanitario (ANDA)</span>
                                </label>
                                
                                <div class="hr-text text-muted my-2 small">Opciones de Aprovechamiento</div>

                                <!-- Checkbox: Reúso de Agua -->
                                <label class="form-check">
                                    <input class="form-check-input check-reuso-trigger" type="checkbox" name="destinos[]" value="REUSO" id="check-reuso-agua">
                                    <span class="form-check-label fw-bold text-success">Reúso de Agua Residual</span>
                                </label>

                                <!-- Checkbox: Reúso de Lodos -->
                                <label class="form-check">
                                    <input class="form-check-input check-reuso-trigger" type="checkbox" name="destinos[]" value="REUSO_LODO" id="check-reuso-lodo">
                                    <span class="form-check-label fw-bold text-dark">Reúso de Lodos (Biosólidos)</span>
                                </label>
                            </div>

                            {{-- SUB-PANEL: TIPOS DE REÚSO --}}
                            <div class="card bg-light mt-2 border" id="bloque-reuso" style="display: none;">
                                <div class="card-body p-2">
                                    
                                    {{-- LISTA 1: TIPOS PARA AGUA --}}
                                    <div id="lista-reuso-agua" style="display: none;" class="mb-3">
                                        <label class="form-label small fw-bold text-success mb-1">
                                            <i class="fas fa-water me-1"></i> Tipos de Reúso (Agua):
                                        </label>
                                        <div class="bg-white p-2 border rounded" style="max-height: 150px; overflow-y: auto;">
                                            @foreach($tiposReuso->where('aplicacion', 'AGUA') as $tr)
                                            <label class="form-check mb-1">
                                                <input class="form-check-input" type="checkbox" name="tipos_reuso[]" value="{{ $tr->id_tipo_reuso }}">
                                                <span class="form-check-label small lh-sm">
                                                    <strong>{{ $tr->nombre }}</strong><br>
                                                    <span class="text-muted" style="font-size: 0.7rem">{{ Str::limit($tr->descripcion, 50) }}</span>
                                                </span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- LISTA 2: TIPOS PARA LODO --}}
                                    <div id="lista-reuso-lodo" style="display: none;">
                                        <label class="form-label small fw-bold text-dark mb-1">
                                            <i class="fas fa-cubes me-1"></i> Tipos de Reúso (Biosólidos):
                                        </label>
                                        <div class="bg-white p-2 border rounded" style="max-height: 150px; overflow-y: auto;">
                                            @foreach($tiposReuso->where('aplicacion', 'LODO') as $tr)
                                            <label class="form-check mb-1">
                                                <input class="form-check-input" type="checkbox" name="tipos_reuso[]" value="{{ $tr->id_tipo_reuso }}">
                                                <span class="form-check-label small lh-sm">
                                                    <strong>{{ $tr->nombre }}</strong><br>
                                                    <span class="text-muted" style="font-size: 0.7rem">{{ Str::limit($tr->descripcion, 50) }}</span>
                                                </span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" onclick="simular()" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-calculator me-2"></i> Simular Requisitos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: RESULTADOS --}}
        <div class="col-md-8">
            <div class="card" style="min-height: 500px;">
                <div class="card-header">
                    <h3 class="card-title">Parámetros a Monitorear</h3>
                    <div class="card-actions" id="loading-spinner" style="display: none;">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    </div>
                </div>
                <div class="card-body p-0" id="contenedor-resultados">
                    
                    {{-- ESTADO INICIAL (VACÍO) --}}
                    <div class="empty">
                        <div class="empty-img"><img src="https://cdn-icons-png.flaticon.com/512/1541/1541425.png" height="128" alt=""></div>
                        <p class="empty-title">Esperando simulación</p>
                        <p class="empty-subtitle text-muted">
                            Configure las características de la planta a la izquierda y presione "Simular" para ver la normativa aplicable.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. CONTROL DE VISIBILIDAD DE SECTORES
    function toggleSectores() {
        var tipo = document.querySelector('input[name="tipo_ptar"]:checked').value;
        var bloque = document.getElementById('bloque-sectores');
        if(tipo === 'ESPECIAL') {
            bloque.style.display = 'block';
        } else {
            bloque.style.display = 'none';
            // Limpiar selección al ocultar
            var select = document.querySelector('select[name="sectores[]"]');
            select.selectedIndex = -1;
        }
    }

    // 2. CONTROL DE VISIBILIDAD DE REÚSO (AGUA O LODOS)
    function toggleReuso() {
        var checkAgua = document.getElementById('check-reuso-agua');
        var checkLodo = document.getElementById('check-reuso-lodo');
        
        var divAgua = document.getElementById('lista-reuso-agua');
        var divLodo = document.getElementById('lista-reuso-lodo');
        var bloquePrincipal = document.getElementById('bloque-reuso');

        // 1. Manejar lista de AGUA
        if (checkAgua.checked) {
            divAgua.style.display = 'block';
        } else {
            divAgua.style.display = 'none';
            // Limpiar checkboxes hijos de agua
            divAgua.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = false);
        }

        // 2. Manejar lista de LODO
        if (checkLodo.checked) {
            divLodo.style.display = 'block';
        } else {
            divLodo.style.display = 'none';
            // Limpiar checkboxes hijos de lodo
            divLodo.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = false);
        }

        // 3. Mostrar bloque contenedor si al menos uno está activo
        if (checkAgua.checked || checkLodo.checked) {
            bloquePrincipal.style.display = 'block';
        } else {
            bloquePrincipal.style.display = 'none';
        }
    }

    // 3. ENVIAR FORMULARIO (AJAX)
    function simular() {
        var form = document.getElementById('form-simulador');
        var formData = new FormData(form);
        var spinner = document.getElementById('loading-spinner');
        var container = document.getElementById('contenedor-resultados');

        spinner.style.display = 'block';
        container.style.opacity = '0.5';

        fetch("{{ route('admin.dsh.simulador.calcular') }}", {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            spinner.style.display = 'none';
            container.style.opacity = '1';
        })
        .catch(error => {
            console.error('Error:', error);
            spinner.style.display = 'none';
            container.style.opacity = '1';
            alert('Ocurrió un error al procesar la simulación.');
        });
    }

    // Inicializar estado visual al cargar
    document.addEventListener("DOMContentLoaded", function() {
        toggleSectores();
        toggleReuso();

        // Asignar listeners a los checks de reúso
        var triggers = document.querySelectorAll('.check-reuso-trigger');
        triggers.forEach(function(el) {
            el.addEventListener('change', toggleReuso);
        });
    });
</script>
@endsection