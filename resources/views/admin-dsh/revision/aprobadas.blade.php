@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Programaciones Anuales Aprobadas')

@section('content')
<div class="container-xl">
    
    {{-- ALERTAS DE SISTEMA (Para mostrar el resultado de la sincronización) --}}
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

    {{-- FILTROS Y BÚSQUEDA --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.dsh.revision.aprobadas') }}" method="GET">
                <div class="row g-2">
                    {{-- Filtro por Año --}}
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

                    {{-- Buscador por Texto --}}
                    <div class="col-md-8">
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

                    {{-- Botón Limpiar --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('admin.dsh.revision.aprobadas') }}" class="btn btn-outline-secondary w-100">
                            Limpiar Filtros
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA DE RESULTADOS --}}
    <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Listado de Cronogramas Oficiales</h3>
            
            <div class="d-flex align-items-center gap-2"> {{-- Cambié gap-3 a gap-2 --}}
                
                {{-- 1. BADGE --}}
                <span class="badge bg-success text-white me-2">
                    {{ $programaciones->total() }} registros
                </span>

                {{-- 2. BOTÓN VER CALENDARIO (NUEVO) --}}
                <a href="{{ route('admin.dsh.calendario.index') }}" class="btn btn-outline-primary shadow-sm">
                    <i class="fas fa-calendar-alt me-2"></i> Ver Agenda
                </a>

                {{-- 3. BOTÓN SINCRONIZACIÓN MASIVA (MODIFICADO) --}}
                <form action="{{ route('admin.dsh.eventos.sincronizar_todo') }}" method="POST" id="form-sincronizacion">
                    @csrf
                    {{-- Nota: type="button" para que no envíe el form automáticamente --}}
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
                        <th>Titular / Gestor</th>
                        <th>Datos Operativos</th>
                        <th>Aprobación</th>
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
                                {{-- Lógica para mostrar Titular --}}
                                <div class="text-truncate" style="max-width: 200px;">
                                    <i class="fas fa-user text-muted"></i> 
                                    {{ $prog->ptar->titular->TITU_NOMBRE ?? 'No definido' }}
                                </div>
                                {{-- Si hay un gestor diferente, mostrarlo --}}
                                @if($prog->ptar->gestor)
                                    <div class="small text-muted mt-1">
                                        <i class="fas fa-user-cog"></i> 
                                        {{ $prog->ptar->gestor->TITU_NOMBRE }}
                                    </div>
                                @endif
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
                                    <i class="fas fa-calendar-check text-success"></i>
                                    {{ \Carbon\Carbon::parse($prog->fecha_actualizacion)->format('d/m/Y') }}
                                </div>
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($prog->fecha_actualizacion)->format('H:i A') }}
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    {{-- Ver Detalle --}}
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

                                    {{-- Descargar PDF --}}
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
                                <div class="empty">
                                    <div class="empty-icon">
                                        <i class="fas fa-folder-open fa-2x text-muted"></i>
                                    </div>
                                    <p class="empty-title">No se encontraron resultados</p>
                                    <p class="empty-subtitle text-muted">
                                        Intenta cambiar el año seleccionado o el término de búsqueda.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="card-footer d-flex align-items-center">
            {{ $programaciones->withQueryString()->links() }}
        </div>
    </div>
</div>


<script>
    function confirmarSincronizacion() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Se generarán los eventos en Google Calendar para todas las programaciones aprobadas pendientes. (No se enviarán correos electrónicos).",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#206bc4', // Azul Tabler
            cancelButtonColor: '#d63939', // Rojo Tabler
            confirmButtonText: '<i class="fab fa-google"></i> Sí, Sincronizar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            backdrop: `
                rgba(0,0,123,0.4)
                left top
                no-repeat
            `
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar un estado de "Cargando..." mientras el servidor trabaja
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Conectando con Google Calendar, por favor espere.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                // Enviar el formulario programáticamente
                document.getElementById('form-sincronizacion').submit();
            }
        })
    }
</script>
@endsection