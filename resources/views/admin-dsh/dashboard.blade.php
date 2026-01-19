@extends('layouts.template')

@section('pretittle', 'Administración')
@section('tittle', 'Módulo de Aguas Residuales (DSH)')

@section('content')
<div class="container-xl">
    
    {{-- MENÚ PRINCIPAL DE OPCIONES --}}
    <div class="row row-cards mb-4">
        
        {{-- OPCIÓN 1: Inventario PTAR --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-link card-link-pop text-decoration-none h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-azure-lt">
                            <i class="fas fa-industry fs-2"></i>
                        </span>
                    </div>
                    <h3 class="card-title mb-1">Inventario de PTAR</h3>
                    <div class="text-muted">Consulte y administre el registro de todas las plantas.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 2: Solicitudes de Vinculación --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.solicitudes') }}" class="card card-link card-link-pop text-decoration-none h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-primary-lt">
                            <i class="fas fa-user-plus fs-2"></i>
                        </span>
                        @if($stats['pendientes_vinculacion'] > 0)
                            <span class="badge bg-red badge-notification">{{ $stats['pendientes_vinculacion'] }}</span>
                        @endif
                    </div>
                    <h3 class="card-title mb-1">Solicitudes de Vinculación</h3>
                    <div class="text-muted">Apruebe o rechace las solicitudes de gestión de plantas.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 3: Validación Programación --}}
        <div class="col-sm-6 col-lg-3">
            {{-- Apunta al index de revisión que definimos en las rutas --}}
            <a href="{{ route('admin.dsh.programacion.index') }}" class="card card-link card-link-pop text-decoration-none h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-warning-lt">
                            <i class="fas fa-calendar-check fs-2"></i>
                        </span>
                        @if($stats['pendientes_programacion'] > 0)
                            <span class="badge bg-red badge-notification">{{ $stats['pendientes_programacion'] }}</span>
                        @endif
                    </div>
                    <h3 class="card-title mb-1">Validar Programación</h3>
                    <div class="text-muted">Revise las planificaciones anuales enviadas por los usuarios.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 4: Catálogos --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.catalogos.index') }}" class="card card-link card-link-pop text-decoration-none h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-purple-lt">
                            <i class="fas fa-list-alt fs-2"></i>
                        </span>
                    </div>
                    <h3 class="card-title mb-1">Catálogos</h3>
                    <div class="text-muted">Gestione laboratorios, parámetros y unidades de medida.</div>
                </div>
            </a>
        </div>

    </div>

    {{-- ESTADÍSTICAS RÁPIDAS Y BANDEJA DE TAREAS --}}
    <div class="row row-cards">

        {{-- COLUMNA IZQUIERDA: TARJETAS DE KPIs --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Resumen Operativo</h3>
                </div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        PTARs Activas
                        <span class="badge bg-azure badge-pill">{{ $stats['ptars_activas'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Programaciones Aprobadas ({{ date('Y') }})
                        <span class="badge bg-success badge-pill">{{ $stats['aprobados'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Programaciones Observadas
                        <span class="badge bg-danger badge-pill">{{ $stats['observados'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: BANDEJA DE TAREAS PENDIENTES --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Bandeja de Programaciones Pendientes</h3>
                    @if($stats['pendientes_programacion'] > 0)
                        <div class="ms-auto">
                            <span class="badge bg-warning text-dark">{{ $stats['pendientes_programacion'] }} pendientes</span>
                        </div>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <tbody>
                            @forelse($pendientesProgramacion as $prog)
                                <tr>
                                    <td>
                                        {{-- Nombre de la PTAR y Año --}}
                                        <div><strong>{{ $prog->ptar->nombre_ptar }} ({{ $prog->anio }})</strong></div>
                                        {{-- Nombre del Titular --}}
                                        <div class="text-muted small">
                                            {{ $prog->ptar->titular->TITU_NOMBRE ?? 'Titular no asignado' }}
                                        </div>
                                    </td>
                                    <td class="text-muted">
                                        {{-- Tiempo relativo (ej. hace 2 horas) --}}
                                        Enviado: {{ \Carbon\Carbon::parse($prog->fecha_presentacion)->diffForHumans() }}
                                    </td>
                                    <td class="text-end">
                                        {{-- Botón para ir a la Revisión Específica --}}
                                        <a href="{{ route('admin.dsh.revision.show', $prog->id_programacion) }}" class="btn btn-primary btn-sm">
                                            Revisar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i><br>
                                        ¡No hay programaciones pendientes por revisar!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Paginación --}}
                @if($pendientesProgramacion->hasPages())
                    <div class="card-footer d-flex align-items-center">
                        {{ $pendientesProgramacion->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Calendario de Muestreos Programados</h3>
            </div>
            <div class="card-body">
                <!-- Reemplaza el src con tu URL de calendario público o privado de la organización -->
                <iframe src="https://calendar.google.com/calendar/embed?src=tu_id_de_calendario%40group.calendar.google.com&ctz=America%2FEl_Salvador" 
                        style="border: 0" width="100%" height="600" frameborder="0" scrolling="no"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection