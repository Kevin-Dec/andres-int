@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Programaciones Anuales Aprobadas')

@section('content')
<div class="container-xl">
    
    {{-- ALERTAS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-check-circle me-2"></i></div>
                <div>{{ session('success') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- FILTROS --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.dsh.revision.aprobadas') }}" method="GET">
                <div class="row g-2">
                    {{-- Filtro Año --}}
                    <div class="col-md-2">
                        <label class="form-label">Año</label>
                        <select name="anio" class="form-select" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @foreach($aniosDisponibles as $anio)
                                <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>
                                    {{ $anio }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTRO: CLASIFICACIÓN DE LA PLANTA --}}
                    <div class="col-md-2">
                        <label class="form-label">Clasificación PTAR</label>
                        <select name="clasificacion" class="form-select" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            {{-- ID 1 = Ordinaria en BD --}}
                            <option value="ORDINARIA" {{ request('clasificacion') == 'ORDINARIA' ? 'selected' : '' }}>Ordinaria</option>
                            {{-- ID 2 = Especial en BD --}}
                            <option value="ESPECIAL" {{ request('clasificacion') == 'ESPECIAL' ? 'selected' : '' }}>Especial</option>
                        </select>
                    </div>

                    {{-- Buscador --}}
                    <div class="col-md-6">
                        <label class="form-label">Buscar PTAR</label>
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" 
                                   placeholder="Nombre de la planta o Código DSH..." 
                                   value="{{ request('q') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </div>

                    {{-- Limpiar --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('admin.dsh.revision.aprobadas') }}" class="btn btn-outline-secondary w-100">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA --}}
    <div class="card">
         <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Listado de Cronogramas Oficiales</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success text-white me-2">
                    {{ $programaciones->total() }} registros
                </span>
                <a href="{{ route('admin.dsh.calendario.index') }}" class="btn btn-outline-primary shadow-sm">
                    <i class="fas fa-calendar-alt me-2"></i> Agenda
                </a>
                <form action="{{ route('admin.dsh.eventos.sincronizar_todo') }}" method="POST" id="form-sincronizacion">
                    @csrf
                    <button type="button" class="btn btn-primary shadow-sm" onclick="confirmarSincronizacion()">
                        <i class="fab fa-google me-2"></i> Sincronizar Todo
                    </button>
                </form>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th class="w-1">Año</th>
                        <th>Código / PTAR</th>
                        <th>Titular / Técnico / Tipo</th>
                        <th>Datos Operativos</th>
                        <th>Estado Actual</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programaciones as $prog)
                        <tr>
                            <td>
                                <div class="text-primary fs-3 fw-bold">{{ $prog->anio }}</div>
                            </td>
                            <td>
                                <div><strong>{{ $prog->ptar->codigo_dsh }}</strong></div>
                                <div class="text-muted text-wrap" style="max-width: 300px;">
                                    {{ $prog->ptar->nombre_ptar }}
                                </div>
                            </td>
                            <td>
                                {{-- 1. TITULAR --}}
                                <div class="text-truncate" style="max-width: 200px;">
                                    <i class="fas fa-building text-muted me-1"></i> 
                                    {{ $prog->ptar->titular->TITU_NOMBRE ?? 'No definido' }}
                                </div>

                                {{-- 2. TÉCNICO Y CLASIFICACIÓN --}}
                                <div class="mt-2 pt-1 border-top">
                                    {{-- Revisor --}}
                                    @if($prog->revisor)
                                        <div class="text-azure fw-bold small me-2 mb-1" title="Revisor Asignado">
                                            <i class="fas fa-user-check me-1"></i> 
                                            {{ $prog->revisor->TECN_ALIAS }}
                                        </div>
                                    @else
                                        <div class="small text-muted mb-1">Sin revisor</div>
                                    @endif
                                    
                                    {{-- CLASIFICACIÓN DE LA PLANTA (Basado en id_tipo_ptar) --}}
                                    @if($prog->ptar->id_tipo_ptar == 2)
                                        {{-- ID 2 = ESPECIAL --}}
                                        <span class="badge bg-purple-lt badge-sm" title="Planta Especial">Especial</span>
                                    @elseif($prog->ptar->id_tipo_ptar == 1)
                                        {{-- ID 1 = ORDINARIA --}}
                                        <span class="badge bg-blue-lt badge-sm" title="Planta Ordinaria">Ordinaria</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-muted">Caudal:</span> 
                                    <strong>{{ number_format($prog->caudal_operativo, 2) }} m³/d</strong>
                                </div>
                                <div class="small">
                                    <span class="text-muted">Lodos:</span> 
                                    <strong>{{ number_format($prog->produccion_lodos, 2) }} Ton/año</strong>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge bg-success me-1"></span> Aprobado
                                </div>
                                <div class="small text-muted mt-1">
                                    {{ \Carbon\Carbon::parse($prog->fecha_actualizacion)->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    {{-- NUEVO BOTÓN: REASIGNAR TÉCNICO --}}
                                    <button type="button" 
                                            class="btn btn-ghost-warning btn-sm"
                                            onclick="abrirModalReasignar({{ $prog->id_programacion }}, '{{ $prog->revisor ? $prog->revisor->TECN_ALIAS : 'Sin Asignar' }}', {{ $prog->id_revisor ?? 'null' }})"
                                            data-bs-toggle="tooltip" 
                                            title="Reasignar Técnico Revisor">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>
                                    {{-- BOTÓN BITÁCORA --}}
                                    <button type="button" 
                                            class="btn btn-ghost-secondary btn-sm"
                                            onclick='verBitacora(@json($prog->historial), "{{ $prog->ptar->codigo_dsh }}", "{{ $prog->ptar->nombre_ptar }}")'
                                            data-bs-toggle="tooltip" 
                                            title="Ver Bitácora de Revisiones">
                                        <i class="fas fa-history"></i>
                                    </button>

                                    <a href="{{ route('admin.dsh.revision.show', $prog->id_programacion) }}" 
                                       class="btn btn-ghost-primary btn-sm" 
                                       data-bs-toggle="tooltip" title="Ver Detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('admin.dsh.asignacion.index', $prog->id_programacion) }}" 
                                       class="btn btn-ghost-success btn-sm" 
                                       data-bs-toggle="tooltip" title="Gestionar Logística">
                                        <i class="fas fa-cogs"></i> 
                                    </a>

                                    <a href="{{ route('admin.dsh.revision.pdf', $prog->id_programacion) }}" 
                                       class="btn btn-ghost-danger btn-sm" 
                                       target="_blank" 
                                       data-bs-toggle="tooltip" title="Descargar Cronograma PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-icon">
                                    <i class="fas fa-folder-open fa-2x text-muted"></i>
                                </div>
                                <p class="empty-title mt-3">No se encontraron resultados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex align-items-center">
            {{-- Usamos explícitamente tu vista personalizada de paginación --}}
            {{ $programaciones->withQueryString()->links('pagination.simple-dsh') }}
        </div>
        
    </div>
</div>

{{-- MODAL BITÁCORA --}}
<div class="modal fade" id="modalBitacora" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <div>
                    <h5 class="modal-title fw-bold" id="modalBitacoraTitulo">Bitácora de Revisiones</h5>
                    <div class="text-muted small" id="modalBitacoraSubtitulo"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light-lt">
                <div class="card" style="min-height: 200px;">
                    <div class="card-body">
                        <div class="list-group list-group-flush" id="listaHistorial">
                            {{-- JS INSERTA AQUÍ --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


{{-- MODAL REASIGNAR TÉCNICO --}}
<div class="modal fade" id="modalReasignar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Reasignar Técnico Revisor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="formReasignar" action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Técnico Actual</label>
                        <div class="form-control-plaintext fs-4">
                            <i class="fas fa-user text-secondary me-2"></i> 
                            <span id="txtTecnicoActual" class="fw-bold"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Nuevo Técnico a Asignar</label>
                        <select name="id_tecnico" id="selectNuevoTecnico" class="form-select" required>
                            <option value="">Seleccione un técnico...</option>
                            @if(isset($tecnicos))
                                @foreach($tecnicos as $tecnico)
                                    <option value="{{ $tecnico->TECN_ID }}">{{ $tecnico->TECN_ALIAS }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Motivo de la reasignación</label>
                        <textarea class="form-control" name="motivo_reasignacion" rows="3" placeholder="Ej: Balanceo de carga, periodo vacacional, etc." required maxlength="1000"></textarea>
                        <small class="form-hint">Este motivo quedará registrado en la bitácora oficial del expediente.</small>
                    </div>
                </div>
                
                <div class="modal-footer bg-light-lt">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning ms-auto">
                        <i class="fas fa-save me-2"></i> Aplicar Reasignación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



{{-- SCRIPTS (CONCATENACIÓN TRADICIONAL + + +) --}}
<script>

    function abrirModalReasignar(idProgramacion, nombreTecnicoActual, idRevisorActual) {
        
        // 1. Poner el nombre del técnico actual en el texto
        document.getElementById('txtTecnicoActual').textContent = nombreTecnicoActual;
        
        // 2. Construir la URL del action del formulario dinámicamente
        // Usamos un comodín '__ID__' para que Blade genere la ruta correctamente y luego lo reemplazamos en JS.
        var form = document.getElementById('formReasignar');
        var urlBase = "{{ route('admin.dsh.programacion.reasignar', '__ID__') }}";
        form.action = urlBase.replace('__ID__', idProgramacion);

        // 3. Ocultar al técnico actual del menú desplegable para que no se reasigne a sí mismo
        var select = document.getElementById('selectNuevoTecnico');
        select.value = ''; // Limpiar selección previa
        
        for (var i = 0; i < select.options.length; i++) {
            if (select.options[i].value == idRevisorActual) {
                select.options[i].style.display = 'none'; // Ocultar
            } else {
                select.options[i].style.display = 'block'; // Mostrar
            }
        }

        // 4. Mostrar el Modal
        var myModal = new bootstrap.Modal(document.getElementById('modalReasignar'));
        myModal.show();
    }

    // INTERCEPTAR EL ENVÍO DEL FORMULARIO DE REASIGNACIÓN
    document.getElementById('formReasignar').addEventListener('submit', function(e) {
        e.preventDefault(); // Detenemos el envío automático del formulario

        // Obtenemos el nombre del técnico seleccionado para mostrarlo en la alerta
        var select = document.getElementById('selectNuevoTecnico');
        var nombreNuevoTecnico = select.options[select.selectedIndex].text;

        Swal.fire({
            title: '¿Confirmar reasignación?',
            html: "El expediente será asignado a <strong>" + nombreNuevoTecnico + "</strong> y este cambio quedará registrado en la bitácora.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59f00', // Color amarillo/warning
            cancelButtonColor: '#6c7a89',  // Color gris/cancelar
            confirmButtonText: '<i class="fas fa-exchange-alt"></i> Sí, reasignar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Cerramos el modal de Bootstrap (opcional, para que se vea más limpio)
                var myModalEl = document.getElementById('modalReasignar');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                modal.hide();

                // Mostramos el Loading de SweetAlert
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Guardando los cambios en el sistema...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });

                // Enviamos el formulario al servidor
                this.submit();
            }
        });
    });


    function verBitacora(historial, codigo, nombre) {
        document.getElementById('modalBitacoraTitulo').textContent = codigo;
        document.getElementById('modalBitacoraSubtitulo').textContent = nombre;

        var lista = document.getElementById('listaHistorial');
        lista.innerHTML = ''; 

        if (!historial || historial.length === 0) {
            // Concatenación tradicional
            var emptyHtml = '<div class="text-center py-5 text-muted">' +
                            '<i class="fas fa-info-circle fa-2x mb-3"></i><br>' +
                            'No hay registros históricos para esta programación.' +
                            '</div>';
            lista.innerHTML = emptyHtml;
        } else {
            historial.forEach(function(h) {
                var color = 'secondary';
                var icon = 'circle';
                
                if (h.accion === 'APROBADO') { color = 'success'; icon = 'check-circle'; }
                if (h.accion === 'OBSERVADO') { color = 'danger'; icon = 'exclamation-triangle'; }
                if (h.accion === 'ENVIADO') { color = 'primary'; icon = 'paper-plane'; } 

                var fechaObj = new Date(h.created_at);
                var fecha = fechaObj.toLocaleString('es-SV', {
                    day: 'numeric', month: 'numeric', year: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                });

                var observacion = h.observacion_texto ? h.observacion_texto : '<em class="text-muted">Sin comentarios adicionales.</em>';

                // Concatenación Tradicional (SIN backticks)
                var itemHtml = '<div class="list-group-item">';
                itemHtml +=      '<div class="d-flex justify-content-between align-items-center mb-2">';
                itemHtml +=        '<span class="text-' + color + ' fw-bold text-uppercase">';
                itemHtml +=          '<i class="fas fa-' + icon + ' me-1"></i> ' + h.accion;
                itemHtml +=        '</span>';
                itemHtml +=        '<span class="text-muted small">' + fecha + '</span>';
                itemHtml +=      '</div>';
                itemHtml +=      '<div class="text-dark" style="white-space: pre-wrap; font-size: 0.9rem;">';
                itemHtml +=         observacion;
                itemHtml +=      '</div>';
                itemHtml +=    '</div>';

                lista.insertAdjacentHTML('beforeend', itemHtml);
            });
        }
        var myModal = new bootstrap.Modal(document.getElementById('modalBitacora'));
        myModal.show();
    }

    function confirmarSincronizacion() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Se generarán los eventos en Google Calendar para todas las programaciones aprobadas pendientes.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#206bc4',
            cancelButtonColor: '#d63939',
            confirmButtonText: '<i class="fab fa-google"></i> Sí, Sincronizar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Conectando con Google Calendar...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });
                document.getElementById('form-sincronizacion').submit();
            }
        })
    }
</script>
@endsection