@extends('layouts.template')

@section('pretittle', 'Catálogos DSH')
@section('tittle', 'Gestión de Laboratorios')

@section('content')
<div class="container-xl">
    {{-- ▼▼▼ AQUÍ AGREGAS EL MENÚ DE NAVEGACIÓN ▼▼▼ --}}
    <div class="row mb-3">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.laboratorios') }}" class="nav-link active">
                        <i class="fas fa-flask me-2"></i> Laboratorios
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="nav-link">
                        <i class="fas fa-list me-2"></i> Parámetros
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.unidades') }}" class="nav-link">
                        <i class="fas fa-ruler me-2"></i> Unidades
                    </a>
                </li>
            </ul>
        </div>
    </div>
    {{-- ▲▲▲ FIN DEL MENÚ ▲▲▲ --}}
    
    {{-- Mensajes de Feedback --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div>{{ session('success') }}</div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div>{{ session('error') }}</div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Laboratorios Acreditados</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-primary" onclick="abrirModalCrear()">
                    <i class="fas fa-plus me-2"></i> Nuevo Laboratorio
                </button>
            </div>
        </div>
        
        {{-- Buscador --}}
        <div class="card-body border-bottom py-3">
            <div class="d-flex">
                <div class="ms-auto text-muted">
                    Buscar:
                    <div class="d-inline-block">
                        <form action="{{ route('admin.dsh.catalogos.laboratorios') }}" method="GET">
                            <input type="text" name="busqueda" class="form-control form-control-sm" value="{{ request('busqueda') }}">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Laboratorio</th>
                        <th>Código Acreditación</th>
                        <th>Estado</th>
                        <th class="w-1">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laboratorios as $lab)
                    <tr>
                        <td>{{ $lab->id_laboratorio }}</td>
                        <td class="fw-bold">{{ $lab->nombre }}</td>
                        <td>
                            @if($lab->codigo_acreditacion)
                                <span class="badge bg-azure-lt">{{ $lab->codigo_acreditacion }}</span>
                            @else
                                <span class="text-muted small">--</span>
                            @endif
                        </td>
                        <td>
                            @if($lab->activo)
                                <span class="badge bg-green">Activo</span>
                            @else
                                <span class="badge bg-red">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-ghost-primary btn-sm" 
                                    onclick="abrirModalEditar({{ json_encode($lab) }})">
                                Editar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No se encontraron registros.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer d-flex align-items-center">
            {{ $laboratorios->links() }}
        </div>
    </div>
</div>

{{-- MODAL UNICO (CREAR / EDITAR) --}}
<div class="modal modal-blur fade" id="modal-laboratorio" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nuevo Laboratorio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="form-laboratorio" action="" method="POST">
                @csrf
                {{-- Spoofing para PUT --}}
                <input type="hidden" name="_method" id="method-spoof" value="POST">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Nombre del Laboratorio</label>
                        <input type="text" name="nombre" id="input-nombre" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Código de Acreditación (OSA)</label>
                        <input type="text" name="codigo_acreditacion" id="input-codigo" class="form-control" placeholder="Ej: LECC-001">
                    </div>

                    <div class="mb-3">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="activo" id="check-activo" value="1" checked>
                            <span class="form-check-label">Laboratorio Activo</span>
                        </label>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary ms-auto">Guardar Datos</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Función para abrir modal en modo CREAR
    function abrirModalCrear() {
        // Resetear formulario
        document.getElementById('form-parametro').reset(); // Ojo: ID del form corregido abajo
        document.getElementById('form-laboratorio').reset(); 
        
        document.getElementById('modal-titulo').innerText = "Nuevo Laboratorio";
        document.getElementById('form-laboratorio').action = "{{ route('admin.dsh.catalogos.laboratorios.store') }}";
        document.getElementById('method-spoof').value = "POST";
        document.getElementById('check-activo').checked = true;
        
        var modal = new bootstrap.Modal(document.getElementById('modal-laboratorio'));
        modal.show();
    }

    // Función para abrir modal en modo EDITAR
    function abrirModalEditar(lab) {
        // Llenar campos
        document.getElementById('input-nombre').value = lab.nombre;
        document.getElementById('input-codigo').value = lab.codigo_acreditacion || '';
        document.getElementById('check-activo').checked = (lab.activo == 1);

        // Configurar acción del form
        // Usamos un placeholder ':id' y lo reemplazamos
        let urlUpdate = "{{ route('admin.dsh.catalogos.laboratorios.update', ':id') }}";
        document.getElementById('form-laboratorio').action = urlUpdate.replace(':id', lab.id_laboratorio);
        
        // Cambiar método a PUT
        document.getElementById('method-spoof').value = "PUT";
        document.getElementById('modal-titulo').innerText = "Editar Laboratorio";

        var modal = new bootstrap.Modal(document.getElementById('modal-laboratorio'));
        modal.show();
    }
</script>
@endsection