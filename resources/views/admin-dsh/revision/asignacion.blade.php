@extends('layouts.template')

@section('pretittle', 'Logística y Vigilancia')
@section('tittle', 'Asignación de Inspección DSH')

@section('content')
<div class="container-fluid">
    {{-- ALERTAS DE SISTEMA --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-check-circle me-2"></i></div>
                <div>{{ session('success') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-exclamation-triangle me-2"></i></div>
                <div>{{ session('error') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- CABECERA INFORMATIVA --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-azure-lt">
                <div class="card-body py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase small text-muted">Instalación a Verificar:</span><br>
                        <strong>PTAR:</strong> {{ $programacion->ptar->nombre_ptar }}
                    </div>
                    <div>
                        <span class="text-uppercase small text-muted">Código DSH:</span><br>
                        <strong>{{ $programacion->ptar->codigo_dsh }}</strong>
                    </div>
                    <a href="{{ route('admin.dsh.revision.aprobadas') }}" class="btn btn-sm btn-light shadow-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- COLUMNA IZQUIERDA: VISOR PDF (Referencia) --}}
        <div class="col-lg-6 d-flex flex-column" style="height: 80vh;">
            <div class="card h-100 shadow-sm">
                <div class="card-header">
                    <h3 class="card-title text-muted"><i class="fas fa-file-pdf me-2"></i>Programación Anual (Fuente)</h3>
                </div>
                <div class="card-body p-0 h-100">
                    <iframe src="{{ route('admin.dsh.revision.pdf', $programacion->id_programacion) }}" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: GESTIÓN DE VIGILANCIA --}}
        <div class="col-lg-6 overflow-auto" style="height: 80vh;">
            <div class="card border-primary shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-search-location me-2"></i> Vigilancia de Muestreo (RTS)
                    </h3>
                    <span class="badge bg-white text-primary" title="Reglamento Técnico Salvadoreño">Art. 9.1 RTS</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead>
                            <tr>
                                <th>Fecha Programada</th>
                                <th>Actividad de Muestreo</th>
                                <th>Técnico DSH (Observador)</th>
                                <th class="text-end">Gestión</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($eventosAgrupados as $fecha => $grupoEventos)
                                @php
                                    $primerEvento = $grupoEventos->first();
                                    $estado = $primerEvento->estado_asignacion;
                                    $tecnico = $primerEvento->tecnico;
                                    $laboratorio = $primerEvento->laboratorio->nombre_laboratorio ?? 'Laboratorio Externo';
                                @endphp
                                <tr>
                                    {{-- COLUMNA 1: FECHA --}}
                                    <td>
                                        <div class="fw-bold fs-4">
                                            {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                                        </div>
                                        <div class="text-muted small">
                                            <i class="far fa-clock me-1"></i> 08:00 AM (Est.)
                                        </div>
                                    </td>

                                    {{-- COLUMNA 2: ACTIVIDAD (Ejecutada por Laboratorio) --}}
                                    <td>
                                        {{-- Identificación clara del ejecutor --}}
                                        <div class="text-muted small mb-2 border-bottom pb-1">
                                            <i class="fas fa-flask text-secondary"></i> Ejecutor: <strong>{{ $laboratorio }}</strong>
                                        </div>
                                        
                                        <div class="d-flex flex-column gap-1">
                                            @foreach($grupoEventos as $evt)
                                                @php
                                                    $matrizCodigo = $evt->punto->matriz->codigo ?? 'OTRO';
                                                    $nombrePunto  = $evt->punto->nombre ?? 'Punto sin nombre';
                                                    
                                                    // Colores visuales para diferenciar matrices
                                                    $color = match($matrizCodigo) {
                                                        'AGUA'     => 'azure',  
                                                        'LODO'     => 'brown', 
                                                        'RECEPTOR' => 'teal',  
                                                        default    => 'secondary'
                                                    };
                                                @endphp

                                                <span class="badge bg-{{ $color }}-lt d-block text-start text-wrap">
                                                    {{-- Icono OJO para indicar supervisión --}}
                                                    <i class="fas fa-eye me-1"></i> {{ $nombrePunto }}
                                                    <span class="d-block small opacity-75 mt-1 font-weight-normal">
                                                        Supervisar toma: {{ $evt->punto->matriz->nombre ?? 'N/A' }}
                                                    </span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>

                                    {{-- COLUMNA 3: INSPECTOR DSH --}}
                                    <td>
                                        @if($estado == 'SINCRONIZADO' && $tecnico)
                                            <div class="card card-sm border-info bg-light">
                                                <div class="card-body p-2">
                                                    <div class="text-info fw-bold small text-uppercase mb-1">
                                                        <i class="fas fa-user-shield me-1"></i> Supervisor DSH
                                                    </div>
                                                    <div class="fw-bold text-dark">
                                                        {{ $tecnico->usuarios->USUA_NOMBRE }}
                                                    </div>
                                                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                                        <i class="fas fa-check-double"></i> Valida Cadena de Custodia
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-center p-2 border border-dashed rounded bg-white text-muted">
                                                <i class="fas fa-user-slash fs-2 mb-1 opacity-50"></i>
                                                <div class="small">Sin Supervisor</div>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- COLUMNA 4: BOTÓN --}}
                                    <td class="text-end">
                                        <button type="button" 
                                                class="btn btn-sm {{ $estado == 'SINCRONIZADO' ? 'btn-outline-primary' : 'btn-primary' }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalAsignar"
                                                onclick="cargarModal('{{ $programacion->id_programacion }}', '{{ $fecha }}')">
                                            {{ $estado == 'SINCRONIZADO' ? 'Reasignar' : 'Designar' }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DE ASIGNACIÓN (CON LÓGICA DE VIGILANCIA) --}}
<div class="modal fade" id="modalAsignar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.dsh.eventos.asignar') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary-lt">
                    <h5 class="modal-title"><i class="fas fa-clipboard-list me-2"></i>Asignar Supervisor DSH</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <input type="hidden" name="programacion_id" id="modal_prog_id">
                    <input type="hidden" name="fecha" id="modal_fecha_val">

                    {{-- ALERTA JURÍDICA/TÉCNICA RTS --}}
                    <div class="alert alert-info bg-info-lt border-info small shadow-sm">
                        <div class="d-flex">
                            <div class="me-2"><i class="fas fa-info-circle fs-3"></i></div>
                            <div>
                                <strong>Rol de Vigilancia (Art. 6.5.4 y 9.1 RTS):</strong><br>
                                El técnico DSH asignado actuará como <u>observador y autoridad</u> para:
                                <ul class="mb-0 ps-3 mt-1 text-dark">
                                    <li>Verificar que el <strong>Laboratorio</strong> cumpla el protocolo de toma.</li>
                                    <li>Validar el correcto llenado de la <strong>Cadena de Custodia</strong>.</li>
                                    <li>Generar el informe técnico de seguimiento.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Fecha de la Inspección:</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                            <input type="text" class="form-control fw-bold" id="modal_fecha_texto" disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold required">Técnico DSH a Cargo:</label>
                        <select name="tecnico_id" class="form-select form-select-lg" required>
                            <option value="">-- Seleccione Inspector --</option>
                            @foreach($tecnicos as $tec)
                                <option value="{{ $tec->TECN_ID }}">
                                    {{ $tec->usuarios->USUA_NOMBRE ?? 'Sin Nombre' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted">
                            <i class="fab fa-google text-success"></i> Se enviará la agenda a Google Calendar para coordinación logística.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="fas fa-calendar-check me-2"></i> Confirmar Asignación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT PARA CARGAR DATOS AL MODAL --}}
<script>
    function cargarModal(progId, fecha) {
        document.getElementById('modal_prog_id').value = progId;
        document.getElementById('modal_fecha_val').value = fecha;
        
        // Formato visual amigable para la fecha
        const dateObj = new Date(fecha + 'T00:00:00');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('modal_fecha_texto').value = dateObj.toLocaleDateString('es-ES', options); 
    }
</script>
@endsection