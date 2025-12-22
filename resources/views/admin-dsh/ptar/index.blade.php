@extends('layouts.template')

@section('pretittle', 'Módulo DSH')
@section('tittle', 'Inventario de Plantas de Tratamiento')

@section('content')
<div class="container-xl">


{{-- MOSTRAR ERRORES DE VALIDACIÓN (IMPORTANTE) --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible" role="alert">
        <div class="d-flex">
            <div><i class="fas fa-exclamation-triangle me-2"></i></div>
            <div>
                <h4 class="alert-title">No se pudo procesar el archivo:</h4>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
@endif

    {{-- MENSAJES DE ÉXITO O ERROR --}}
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
                <div><i class="fas fa-exclamation-circle me-2"></i></div>
                <div>{{ session('error') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado General</h3>
                    
                    <div class="card-actions ms-auto d-flex">
                        
                        {{-- BUSCADOR --}}
                        <form action="" method="GET" class="d-flex me-2">
                            <div class="input-icon">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Buscar por nombre o código..." name="busqueda" value="{{ request('busqueda') }}">
                            </div>
                        </form>

                        {{-- BOTÓN IMPORTAR CSV --}}
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImportar">
                            <i class="fas fa-file-csv me-2"></i> Importar CSV
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre PTAR</th>
                                <th>Tipo</th>
                                <th>Ubicación</th>
                                <th>Titular</th>
                                <th>Estado</th>
                                <th class="text-end">Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ptars as $ptar)
                            <tr>
                                <td><span class="text-muted">{{ $ptar->codigo_dsh }}</span></td>
                                <td>
                                    <span class="font-weight-bold">{{ $ptar->nombre_ptar }}</span>
                                </td>
                                <td>
                                    @if($ptar->id_tipo_ptar == 1)
                                        <span class="badge bg-azure-lt">Ordinaria</span>
                                    @else
                                        <span class="badge bg-purple-lt">Especial</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($ptar->direccion_fisica, 30) }}</td>
                                <td>{{ $ptar->titular->nombre_titular ?? 'Sin Asignar' }}</td>
                                <td>
                                    @if($ptar->estado == 'ACTIVA')
                                        <span class="badge bg-success me-1"></span> Activa
                                    @else
                                        <span class="badge bg-danger me-1"></span> {{ $ptar->estado }}
                                    @endif
                                </td>
                                
                               <td class="text-end">
    <div class="btn-list flex-nowrap justify-content-end">
        
        {{-- BOTÓN VER --}}
        <a href="{{ route('admin.dsh.ptar.show', $ptar->id_ptar) }}" class="btn btn-icon btn-ghost-secondary btn-sm" title="Ver ficha">
            <i class="fas fa-eye"></i>
        </a>

        {{-- BOTÓN EDITAR --}}
        <a href="{{ route('admin.dsh.ptar.edit', $ptar->id_ptar) }}" class="btn btn-icon btn-ghost-primary btn-sm" title="Editar registro">
            <i class="fas fa-edit"></i>
        </a>

        {{-- BOTÓN ELIMINAR (Soft Delete) --}}
        <form action="{{ route('admin.dsh.ptar.destroy', $ptar->id_ptar) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de enviar esta PTAR a la papelera?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-icon btn-ghost-danger btn-sm" title="Eliminar">
                <i class="fas fa-trash"></i>
            </button>
        </form>

    </div>
</td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-folder-open fs-2 text-muted mb-2"></i>
                                    <p class="text-muted">No se encontraron plantas registradas.</p>
                                </td>
                            </tr>
                            
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer d-flex align-items-center">
    <p class="m-0 text-muted">
        Mostrando <span>{{ $ptars->firstItem() }}</span> a <span>{{ $ptars->lastItem() }}</span> de <span>{{ $ptars->total() }}</span> registros
    </p>
    
    <div class="ms-auto">
        {{-- Llamamos explícitamente a 'pagination.simple-dsh' --}}
        {{ $ptars->appends(request()->query())->links('pagination.simple-dsh') }}
    </div>
</div>
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- MODAL DE IMPORTACIÓN --}}
{{-- =============================================================== --}}
{{-- MODAL DE IMPORTACIÓN --}}
<div class="modal fade" id="modalImportar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        {{-- Fíjate que la etiqueta FORM envuelve todo el contenido del modal --}}
        <form action="{{ route('admin.dsh.ptar.importar') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            
            <div class="modal-header">
                <h5 class="modal-title">Importar Inventario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="alert alert-info">
                    <small>El sistema generará el código (Ej: PTAR-ORD-0001) y buscará el distrito automáticamente.</small>
                </div>

                {{-- AQUÍ ESTABA EL ERROR: El 'name' debe ser 'tipo_planta' --}}
                <div class="mb-3">
                    <label class="form-label">Tipo de Plantas a Importar</label>
                    <select name="tipo_planta" class="form-select">
                        <option value="ORD">Ordinarias (Domésticas)</option>
                        <option value="ESP">Especiales (Industriales)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Archivo CSV</label>
                    <input type="file" name="archivo_csv" class="form-control" required>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary ms-auto">Cargar Datos</button>
            </div>
        </form>
    </div>
</div>
@endsection