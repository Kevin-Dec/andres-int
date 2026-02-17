@extends('layouts.template')

@section('pretittle', 'Gestión de PTAR')
@section('tittle', isset($ptar) ? 'Editar Planta' : 'Nueva Planta')

{{-- CSS ADICIONAL PARA LA VALIDACIÓN --}}
<style>
    /* Borde rojo para TomSelect cuando hay error */
    .ts-control.is-invalid {
        border-color: #d63939 !important;
        background-image: none;
        box-shadow: 0 0 0 0.25rem rgba(214, 57, 57, 0.25);
    }
    
    /* Borde rojo para inputs normales */
    .form-control.is-invalid {
        border-color: #d63939;
    }
</style>

@section('content')
<div class="container-xl">
    
    {{-- Mensajes de Error de Validación (Respaldo Servidor) --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-exclamation-triangle me-2"></i></div>
                <div>
                    <h4 class="alert-title">Por favor corrige los siguientes errores:</h4>
                    <ul class="mb-0 text-muted">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <form id="form-ptar" action="{{ isset($ptar) ? route('admin.dsh.ptar.update', $ptar->id_ptar) : route('admin.dsh.ptar.store') }}" method="POST">
        @csrf
        @if(isset($ptar)) @method('PUT') @endif

        <div class="row row-cards">
            
            {{-- COLUMNA IZQUIERDA: DATOS GENERALES --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Identificación</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">Código DSH</label>
                            <input type="text" name="codigo_dsh" class="form-control font-monospace" 
                                   value="{{ old('codigo_dsh', $ptar->codigo_dsh ?? '') }}" 
                                   placeholder="Ej: PTAR-ORD-0001" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required">Nombre de la Planta</label>
                            <input type="text" name="nombre_ptar" class="form-control" 
                                   value="{{ old('nombre_ptar', $ptar->nombre_ptar ?? '') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-select">
                                    <option value="ACTIVA" {{ (old('estado', $ptar->estado ?? '') == 'ACTIVA') ? 'selected' : '' }}>ACTIVA</option>
                                    <option value="INACTIVA" {{ (old('estado', $ptar->estado ?? '') == 'INACTIVA') ? 'selected' : '' }}>INACTIVA</option>
                                    <option value="EN_CIERRE" {{ (old('estado', $ptar->estado ?? '') == 'EN_CIERRE') ? 'selected' : '' }}>EN CIERRE</option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label required">Tipo</label>
                                <select name="id_tipo_ptar" class="form-select">
                                    <option value="1" {{ (old('id_tipo_ptar', $ptar->id_tipo_ptar ?? '') == 1) ? 'selected' : '' }}>Ordinaria</option>
                                    <option value="2" {{ (old('id_tipo_ptar', $ptar->id_tipo_ptar ?? '') == 2) ? 'selected' : '' }}>Especial</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLUMNA DERECHA: PESTAÑAS DETALLADAS --}}
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#tab-ubicacion" class="nav-link active" data-bs-toggle="tab"><i class="fas fa-map-marker-alt me-2"></i> Ubicación</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab-contacto" class="nav-link" data-bs-toggle="tab"><i class="fas fa-user-tie me-2"></i> Titular y Proyecto</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab-tecnico" class="nav-link" data-bs-toggle="tab"><i class="fas fa-cogs me-2"></i> Datos Técnicos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            
                            {{-- TAB 1: UBICACIÓN --}}
                            <div class="tab-pane active show" id="tab-ubicacion">
                                <div class="mb-3">
                                    <label class="form-label required">Ubicación Administrativa (Distrito)</label>
                                    {{-- SIN REQUIRED EN HTML --}}
                                    <select name="id_municipio" id="select-distrito" placeholder="Escriba para buscar...">
                                        <option value="">Seleccione un distrito...</option>
                                        @foreach($distritos as $d)
                                            <option value="{{ $d->DIST_ID }}" 
                                                {{ (old('id_municipio', $ptar->id_municipio ?? '') == $d->DIST_ID) ? 'selected' : '' }}>
                                                {{ $d->nombre_completo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-hint text-muted">Puede buscar por Departamento, Municipio o Distrito.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Dirección Física Exacta</label>
                                    <textarea name="direccion_fisica" class="form-control" rows="2" placeholder="Calle, Colonia, número de casa, referencia...">{{ old('direccion_fisica', $ptar->direccion_fisica ?? '') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Latitud</label>
                                        <input type="text" name="latitud" class="form-control" placeholder="13.XXXXXX" value="{{ old('latitud', $ptar->latitud ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Longitud</label>
                                        <input type="text" name="longitud" class="form-control" placeholder="-89.XXXXXX" value="{{ old('longitud', $ptar->longitud ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 2: CONTACTO Y TITULAR (CASCADA) --}}
                            <div class="tab-pane" id="tab-contacto">
                                
                                {{-- 1. SELECTOR DE TITULAR --}}
                                <div class="mb-3">
                                    <label class="form-label">Titular (Propietario)</label>
                                    <select name="TITU_ID" id="select-titular">
                                        <option value="">Sin Asignar (Buscar...)</option>

                                        {{-- Pre-carga en Edición --}}
                                        @if(isset($ptar) && $ptar->TITU_ID && isset($titularActual))
                                            <option value="{{ $ptar->TITU_ID }}" 
                                                    data-nit="{{ $titularActual->TITU_NIT }}" selected>
                                                {{ $titularActual->TITU_NOMBRE }} (NIT: {{ $titularActual->TITU_NIT ?? 'S/N' }})
                                            </option>
                                        @endif

                                        {{-- Pre-carga en Error de Validación --}}
                                        @if(old('TITU_ID') && (!isset($ptar) || old('TITU_ID') != $ptar->TITU_ID))
                                            @php $oldT = \App\Models\Titular::find(old('TITU_ID')); @endphp
                                            @if($oldT)
                                                <option value="{{ $oldT->TITU_ID }}" data-nit="{{ $oldT->TITU_NIT }}" selected>
                                                    {{ $oldT->TITU_NOMBRE }} (NIT: {{ $oldT->TITU_NIT }})
                                                </option>
                                            @endif
                                        @endif
                                    </select>
                                    <small class="form-hint text-muted">
                                        <i class="fas fa-search me-1"></i> Busque por Nombre o NIT.
                                    </small>
                                </div>

                                {{-- 2. SELECTOR DE PROYECTO (Depende del NIT del Titular) --}}
                                <div class="mb-3">
                                    <label class="form-label">Vincular a Proyecto SEA</label>
                                    <select name="id_proyecto_sea" id="select-proyecto" placeholder="Seleccione...">
                                        <option value="">Ninguno</option>
                                        
                                        {{-- Pre-carga en Edición --}}
                                        @if(isset($ptar) && $ptar->id_proyecto_sea && isset($proyectoActual))
                                            <option value="{{ $ptar->id_proyecto_sea }}" selected>
                                                {{ $proyectoActual->PROY_INICIALIDENTIFICADOR }}-{{ $proyectoActual->PROY_IDENTIFICADOR }}-{{ $proyectoActual->PROY_ANIOIDENTIFICADOR }} | {{ $proyectoActual->PROY_NOMBRE }}
                                            </option>
                                        @endif
                                    </select>
                                    <small class="form-hint text-muted">
                                        Muestra los proyectos asociados al <strong>NIT</strong> del titular seleccionado arriba.
                                    </small>
                                </div>

                                <div class="hr-text">Contacto Operativo</div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nombre del Contacto</label>
                                        <input type="text" name="contacto_nombre" class="form-control" value="{{ old('contacto_nombre', $ptar->detalle->contacto_nombre ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Teléfono</label>
                                        <input type="text" name="contacto_telefono" class="form-control" value="{{ old('contacto_telefono', $ptar->detalle->contacto_telefono ?? '') }}">
                                    </div>
                                    
                                    {{-- EMAIL CON VALIDACIÓN JS --}}
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Correo Electrónico (Múltiples separados por ";")</label>
                                        <input type="text" 
                                               id="input-email" 
                                               name="contacto_email" 
                                               class="form-control" 
                                               placeholder="ejemplo@dominio.com; otro@dominio.com"
                                               value="{{ old('contacto_email', $ptar->detalle->contacto_email ?? '') }}">
                                        <small class="form-hint">Para agregar varios correos, sepárelos con punto y coma (;)</small>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 3: TÉCNICO --}}
                            <div class="tab-pane" id="tab-tecnico">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Permiso Ambiental</label>
                                        <input type="text" name="permiso_ambiental" class="form-control" value="{{ old('permiso_ambiental', $ptar->detalle->permiso_ambiental ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Medio Receptor</label>
                                        <input type="text" name="nombre_medio_receptor" class="form-control" value="{{ old('nombre_medio_receptor', $ptar->detalle->nombre_medio_receptor ?? '') }}">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Estado de Funcionamiento (Detalle)</label>
                                        <input type="text" name="estado_funcionamiento" class="form-control" placeholder="Ej: Operando normalmente, En mantenimiento..." value="{{ old('estado_funcionamiento', $ptar->detalle->estado_funcionamiento ?? '') }}">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Observaciones / Bitácora</label>
                                        <textarea name="observaciones" class="form-control" rows="4">{{ old('observaciones', $ptar->detalle->observaciones ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    {{-- PIE DE FORMULARIO --}}
                    <div class="card-footer d-flex justify-content-end align-items-center">
                        <a href="{{ route('admin.dsh.ptar.index') }}" class="btn btn-link link-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> {{ isset($ptar) ? 'Actualizar Registro' : 'Guardar Planta' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- ESTILOS Y SCRIPTS PARA EL BUSCADOR (TOMSELECT) --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<!-- CSS de SweetAlert2 -->
<link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css" rel="stylesheet">
<!-- JS de SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // ======================================================
        // 1. MANEJO DE ALERTAS DEL SERVIDOR (LARAVEL)
        // ======================================================
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Error de Validación',
                html: `
                    <ul style="text-align: left;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                confirmButtonText: 'Entendido'
            });
        @endif

        // ======================================================
        // 2. CONFIGURACIÓN DE TOMSELECT (PROYECTOS Y TITULARES)
        // ======================================================
        
        // CONFIGURACIÓN PROYECTO SELECT
        var proyectoSelect = new TomSelect("#select-proyecto", {
            valueField: 'id',
            labelField: 'text',
            searchField: 'text',
            placeholder: "Seleccione un proyecto...",
            plugins: ['clear_button'],
            // Renderizado personalizado para que se vea bien
            render: {
                option: function(data, escape) {
                    return '<div class="py-2 px-3 border-bottom text-wrap">' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="text-truncate">' + escape(data.text) + '</div>';
                }
            }
        });

        // Función para llamar a la API
        function cargarProyectos(nit, proyectoPreseleccionado = null) {
            if(!nit) return;

            var wrapper = proyectoSelect.wrapper;
            wrapper.style.opacity = '0.5';

            proyectoSelect.clearOptions();

            var url = "{{ route('admin.dsh.api.proyectos') }}?nit=" + encodeURIComponent(nit);
            
            fetch(url)
                .then(response => response.json())
                .then(json => {
                    proyectoSelect.addOption(json);
                    proyectoSelect.refreshOptions(false);

                    if (proyectoPreseleccionado) {
                        proyectoSelect.setValue(proyectoPreseleccionado);
                    }
                })
                .catch(err => console.error("Error cargando proyectos:", err))
                .finally(() => {
                    wrapper.style.opacity = '1';
                });
        }

        // CONFIGURACIÓN TITULAR SELECT
        var titularSelect = new TomSelect("#select-titular", {
            valueField: 'id',
            labelField: 'text',
            searchField: 'text',
            placeholder: "Buscar titular...",
            plugins: ['clear_button'],
            
            // Renderizado bonito
            render: {
                option: function(data, escape) {
                    return '<div class="py-2 px-3 border-bottom">' +
                        '<div class="font-weight-bold">' + escape(data.text.split('(')[0]) + '</div>' +
                        '<div class="text-muted small">' + escape(data.nit ? 'NIT: ' + data.nit : '') + '</div>' +
                    '</div>';
                },
                item: function(data, escape) {
                    return '<div class="text-truncate" title="' + escape(data.text) + '">' + escape(data.text) + '</div>';
                }
            },

            // Carga Remota AJAX
            load: function(query, callback) {
                if (query.length < 3) return callback();
                var url = "{{ route('admin.dsh.api.titulares') }}?q=" + encodeURIComponent(query);
                fetch(url).then(res => res.json()).then(json => callback(json)).catch(() => callback());
            },

            // AL CAMBIAR MANUALMENTE EL TITULAR
            onChange: function(value) {
                proyectoSelect.clear(); 
                
                if (!value) {
                    proyectoSelect.clearOptions();
                    return;
                }

                var data = this.options[value];
                var nit = null;

                if (data && data.nit) {
                    nit = data.nit;
                } else {
                    var domOption = document.querySelector(`#select-titular option[value="${value}"]`);
                    if(domOption) nit = domOption.getAttribute('data-nit');
                }

                if(nit) cargarProyectos(nit);
            }
        });

        // 3. LÓGICA DE INICIO (EDICIÓN)
        function inicializarEdicion() {
            var opcionSeleccionada = document.querySelector('#select-titular option[selected]');
            
            if (opcionSeleccionada) {
                var nitInicial = opcionSeleccionada.getAttribute('data-nit');
                var proyectoGuardadoId = "{{ $ptar->id_proyecto_sea ?? '' }}";

                if (nitInicial) {
                    cargarProyectos(nitInicial, proyectoGuardadoId);
                }
            }
        }

        inicializarEdicion();

        // 4. Inicializar Distrito (Si existe)
        if(document.getElementById("select-distrito")){
            new TomSelect("#select-distrito", { 
                create: false, 
                sortField: {field: "text"}, 
                plugins: ['clear_button'] 
            });
        }

        // ======================================================
        // 5. VALIDACIÓN CON SWEETALERT ANTES DE ENVIAR
        // ======================================================
        var formulario = document.getElementById('form-ptar');

        if(formulario) {
            formulario.addEventListener('submit', function(event) {
                event.preventDefault(); 

                let errores = [];
                let foco = null;

                // --- A. Validar Ubicación ---
                var selectMuni = document.getElementById('select-distrito');
                var tsWrapperMuni = selectMuni.nextElementSibling.querySelector('.ts-control');

                if (!selectMuni.value) {
                    errores.push("Debe seleccionar una <b>Ubicación Administrativa</b>.");
                    tsWrapperMuni.classList.add('is-invalid'); 
                } else {
                    tsWrapperMuni.classList.remove('is-invalid');
                }

                // --- B. Validar Titular (Opcional) ---
                var selectTitu = document.getElementById('select-titular');
                if(selectTitu && !selectTitu.value) {
                     // Si quieres que sea obligatorio descomenta:
                     // errores.push("Debe asignar un <b>Titular (Propietario)</b>.");
                }

                // --- C. Validar Emails Múltiples ---
                var inputEmail = document.getElementById('input-email'); 
                var rawEmails = inputEmail.value.trim();
                
                if (rawEmails.length > 0) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    // Separar por ; y limpiar espacios vacíos
                    var emails = rawEmails.split(';').map(e => e.trim()).filter(e => e !== "");
                    var hayErrorEmail = false;

                    // Revisamos si alguno falla
                    for (let email of emails) {
                        if (!emailRegex.test(email)) {
                            hayErrorEmail = true;
                            break; 
                        }
                    }

                    if (hayErrorEmail) {
                        // Mensaje GENÉRICO
                        errores.push("El campo de <b>Correo Electrónico</b> contiene direcciones no válidas.<br><small class='text-muted'>Asegúrese de usar formatos correctos (ej: usuario@dominio.com) y separarlos únicamente con punto y coma (;).</small>");
                        inputEmail.classList.add('is-invalid');
                    } else {
                        inputEmail.classList.remove('is-invalid');
                    }
                }

                // --- D. DECISIÓN FINAL ---
                if (errores.length > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Datos Incompletos',
                        html: '<ul style="text-align: left;"><li>' + errores.join('</li><li>') + '</li></ul>',
                        confirmButtonText: 'Corregir',
                        confirmButtonColor: '#d63939'
                    });
                } else {
                    Swal.fire({
                        title: '¿Guardar Cambios?',
                        text: "Se actualizará la información de la planta en el sistema.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#206bc4',
                        cancelButtonColor: '#d63939',
                        confirmButtonText: 'Sí, Guardar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            formulario.submit();
                        }
                    });
                }
            });
        }
    });
</script>

@endsection