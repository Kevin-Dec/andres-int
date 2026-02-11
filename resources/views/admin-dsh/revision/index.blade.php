@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Bandeja de Validación de Programaciones')

@section('content')
<div class="container-xl">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Solicitudes Enviadas</h3>
                    
                    {{-- Buscador --}}
                    <div class="card-actions ms-auto">
                        <form action="" method="GET">
                            <div class="input-icon">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Buscar..." name="q" value="{{ request('q') }}">
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th>PTAR</th>
                                <th>Titular / Revisor</th> {{-- Título actualizado --}}
                                <th>Año</th>
                                <th>Fecha Recepción</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($programaciones as $item)
                            <tr>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar me-2 bg-blue-lt">
                                            <i class="fas fa-water"></i>
                                        </span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $item->ptar->nombre_ptar }}</div>
                                            <div class="text-muted"><a href="#" class="text-reset">{{ $item->ptar->codigo_dsh }}</a></div>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- COLUMNA MODIFICADA: TITULAR Y TÉCNICO --}}
                                <td>
                                    {{-- 1. Titular (Empresa) --}}
                                    <div class="mb-1 text-truncate" style="max-width: 250px;">
                                        <i class="fas fa-building text-muted me-1" title="Titular"></i>
                                        {{ $item->ptar->titular->TITU_NOMBRE ?? ($item->ptar->gestor->TITU_NOMBRE ?? 'Sin Titular') }} 
                                    </div>

                                    {{-- 2. Técnico Revisor --}}
                                    <div class="small">
                                        @if($item->revisor)
                                            {{-- Si hay técnico asignado: Muestra Alias en Azul --}}
                                            <span class="text-azure fw-bold" title="Técnico Revisor Asignado">
                                                <i class="fas fa-user-check me-1"></i> 
                                                {{ $item->revisor->TECN_ALIAS }}
                                            </span>
                                        @else
                                            {{-- Si no hay técnico: Muestra Badge Naranja --}}
                                            <span class="badge bg-orange-lt badge-sm">
                                                Sin Revisor
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                {{-- FIN COLUMNA MODIFICADA --}}

                                <td>
                                    <span class="badge bg-azure">{{ $item->anio }}</span>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->fecha_presentacion)->format('d/m/Y') }}
                                    <small class="d-block text-muted">
                                        {{ \Carbon\Carbon::parse($item->fecha_presentacion)->format('H:i A') }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-warning me-1"></span> Pendiente
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.dsh.revision.show', $item->id_programacion) }}" class="btn btn-primary">
                                        <i class="fas fa-edit me-1"></i> Revisar
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <div class="empty-icon">
                                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                                    </div>
                                    <p class="empty-title mt-3">¡Todo listo!</p>
                                    <p class="empty-subtitle text-muted">
                                        No hay programaciones pendientes de revisión en este momento.
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Mostrando {{ $programaciones->firstItem() }} a {{ $programaciones->lastItem() }} de {{ $programaciones->total() }} registros</p>
                    <ul class="pagination m-0 ms-auto">
                        {{ $programaciones->appends(request()->query())->links() }}
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection