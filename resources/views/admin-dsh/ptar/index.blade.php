@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Inventario de Plantas de Tratamiento')

@section('content')
<div class="container-xl">

    {{-- ALERTAS --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div><i class="fas fa-exclamation-triangle me-2"></i></div>
                <div>
                    <h4 class="alert-title">Error:</h4>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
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

    {{-- =============================================================== --}}
    {{-- DASHBOARD DE ESTADÍSTICAS --}}
    {{-- =============================================================== --}}
    <div class="row row-cards mb-4">
        
        {{-- 1. VINCULADAS (APROBADAS) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'vinculadas']) }}" 
               class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'vinculadas' ? 'border-success' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar"><i class="fas fa-user-check"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-dark">Vinculadas</div>
                            <div class="text-muted small">Aprobadas y Activas</div>
                        </div>
                        <div class="col-auto align-self-center">
                            <div class="h2 mb-0 text-success">{{ $stats['vinculadas'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- 2. SOLICITUDES (PENDIENTES) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'solicitudes']) }}" 
               class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'solicitudes' ? 'border-warning' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-warning text-white avatar"><i class="fas fa-user-clock"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-dark">Solicitudes</div>
                            <div class="text-muted small">Pendientes de Aprobar</div>
                        </div>
                        <div class="col-auto align-self-center">
                            <div class="h2 mb-0 text-warning">{{ $stats['solicitudes'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- 3. LIBRES (SIN ASIGNAR) --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index', ['filtro' => 'libres']) }}" 
               class="card card-sm card-link text-decoration-none shadow-sm {{ request('filtro') == 'libres' ? 'border-secondary' : '' }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-secondary text-white avatar"><i class="fas fa-unlink"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-dark">Libres</div>
                            <div class="text-muted small">Sin Titular Asignado</div>
                        </div>
                        <div class="col-auto align-self-center">
                            <div class="h2 mb-0 text-secondary">{{ $stats['libres'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- 4. TOTAL --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-sm card-link text-decoration-none shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-azure text-white avatar"><i class="fas fa-list"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-dark">Total</div>
                            <div class="text-muted small">Inventario Completo</div>
                        </div>
                        <div class="col-auto align-self-center">
                            <div class="h2 mb-0">{{ $stats['total'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- TABLA DE DATOS --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Plantas</h3>
                    <div class="card-actions ms-auto">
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
                                <th>Nombre PTAR</th>
                                <th>Ubicación</th>
                                <th>Usuario Vinculado</th>
                                <th>Estado Gestión</th>
                                <th class="text-end">Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ptars as $ptar)
                            <tr>
                                <td><span class="text-muted">{{ $ptar->codigo_dsh }}</span></td>
                                <td><span class="font-weight-bold">{{ $ptar->nombre_ptar }}</span></td>
                                <td>{{ Str::limit($ptar->direccion_fisica, 25) }}</td>
                                
                                {{-- COLUMNA: USUARIO VINCULADO --}}
                                <td>
                                    @if($ptar->id_titular_gestiona && $ptar->estado_gestion == 'APROBADO')
                                        {{-- CASO 1: VINCULADO Y APROBADO --}}
                                        <div class="d-flex flex-column">
                                            <div class="text-success font-weight-bold" style="font-size: 0.85rem;">
                                                <i class="fas fa-user-check me-1"></i> {{ Str::limit($ptar->TITU_NOMBRE, 25) }}
                                            </div>
                                            <div class="small text-muted" title="Usuario del Sistema">
                                                <i class="fas fa-envelope me-1"></i> {{ $ptar->email_usuario ?? 'Sin email' }}
                                            </div>
                                        </div>

                                    @elseif($ptar->id_titular_gestiona && $ptar->estado_gestion == 'PENDIENTE')
                                        {{-- CASO 2: SOLICITUD PENDIENTE --}}
                                        <div class="d-flex flex-column">
                                            <div class="text-warning font-weight-bold">
                                                <i class="fas fa-clock me-1"></i> {{ Str::limit($ptar->TITU_NOMBRE, 25) }}
                                            </div>
                                            <div class="small text-muted">Solicitud Pendiente</div>
                                        </div>

                                    @else
                                        {{-- CASO 3: SIN ASIGNAR --}}
                                        <span class="text-muted"><i class="fas fa-minus me-1"></i> Disponible</span>
                                    @endif
                                </td>

                                {{-- COLUMNA: ESTADO GESTIÓN --}}
                                <td>
                                    @if($ptar->estado_gestion == 'APROBADO')
                                        <span class="badge bg-success-lt">APROBADO</span>
                                    @elseif($ptar->estado_gestion == 'PENDIENTE')
                                        <span class="badge bg-warning-lt blink">PENDIENTE</span>
                                    @else
                                        <span class="badge bg-secondary-lt">LIBRE</span>
                                    @endif
                                </td>
                                
                                <td class="text-end">
                                    <div class="btn-list flex-nowrap justify-content-end">
                                        <a href="{{ route('admin.dsh.ptar.show', $ptar->id_ptar) }}" class="btn btn-icon btn-ghost-secondary btn-sm" title="Ver"><i class="fas fa-eye"></i></a>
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
@endsection