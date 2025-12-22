@extends('layouts.template')

@section('pretittle', 'Revisión Técnica')
@section('tittle', 'Detalle de Programación Anual')

@section('content')
<div class="container-xl">
    
    {{-- Encabezado con Datos de la PTAR --}}
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title">Información General</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>PTAR:</strong> {{ $programacion->ptar->nombre_ptar }} <br>
                    <strong>Código DSH:</strong> {{ $programacion->ptar->codigo_dsh }} <br>
                    <strong>Titular:</strong> {{ $programacion->ptar->titular->nombre_titular ?? 'N/A' }}
                </div>
                <div class="col-md-6">
                    <strong>Año de Programación:</strong> {{ $programacion->anio }} <br>
                    <strong>Caudal Operativo:</strong> {{ $programacion->caudal_operativo }} m³/día <br>
                    <strong>Estado Actual:</strong> 
                    <span class="badge bg-{{ $programacion->estado == 'ENVIADO' ? 'warning' : ($programacion->estado == 'APROBADO' ? 'success' : 'danger') }}">
                        {{ $programacion->estado }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de Eventos de Muestreo Programados --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">Eventos de Muestreo Propuestos</h3>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead>
                    <tr>
                        <th>Fecha Programada</th>
                        <th>Punto de Monitoreo</th>
                        <th>Tipo Muestra</th>
                        <th>Laboratorio</th>
                        <th>Justificación (Si aplica)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programacion->eventos as $evento)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($evento->fecha_hora_programada)->format('d/m/Y H:i') }}</td>
                        <td>
                            {{ $evento->puntoMonitoreo->nombre ?? 'N/A' }} 
                            <small class="text-muted">({{ $evento->puntoMonitoreo->codigo ?? '' }})</small>
                        </td>
                        <td>{{ $evento->tipo_muestra }}</td>
                        <td>{{ $evento->laboratorio->nombre ?? 'Sin Laboratorio' }}</td>
                        <td>{{ $evento->justificacion ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay eventos de muestreo registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Acciones de Revisión (Formulario) --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Dictamen Técnico</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.dsh.revision.update', $programacion->id_programacion) }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Observaciones Técnicas (Requerido si se devuelve)</label>
                    <textarea name="observaciones" class="form-control" rows="4" placeholder="Escriba aquí las observaciones si la programación requiere correcciones..."></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.dsh.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Volver
                    </a>

                    <div>
                        {{-- Botón Observar (Rechazar) --}}
                        <button type="submit" name="accion" value="OBSERVAR" class="btn btn-danger me-2">
                            <i class="fas fa-exclamation-triangle me-2"></i> Observar y Devolver
                        </button>

                        {{-- Botón Aprobar --}}
                        <button type="submit" name="accion" value="APROBAR" class="btn btn-success">
                            <i class="fas fa-check-circle me-2"></i> Aprobar Programación
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection