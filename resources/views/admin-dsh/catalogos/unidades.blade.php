@extends('layouts.template')

@section('pretittle', 'Catálogos DSH')
@section('tittle', 'Gestión de Unidades de Medida')

@section('content')
<div class="container-xl">

    {{-- MENÚ DE NAVEGACIÓN --}}
    <div class="row mb-3">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.laboratorios') }}" class="nav-link">
                        <i class="fas fa-flask me-2"></i> Laboratorios
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="nav-link">
                        <i class="fas fa-list me-2"></i> Parámetros
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dsh.catalogos.unidades') }}" class="nav-link active">
                        <i class="fas fa-ruler me-2"></i> Unidades
                    </a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div>{{ session('success') }}</div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Unidades</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-primary" onclick="abrirModalCrear()">
                    <i class="fas fa-plus me-2"></i> Nueva Unidad
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Símbolo</th>
                        <th>Tipo</th>
                        <th class="w-1">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unidades as $u)
                    <tr>
                        <td>{{ $u->id_unidad }}</td>
                        <td>{{ $u->nombre }}</td>
                        <td class="fw-bold">{{ $u->simbolo }}</td>
                        <td><span class="badge bg-blue-lt">{{ $u->tipo }}</span></td>
                        <td>
                            <button class="btn btn-ghost-primary btn-sm" onclick="abrirModalEditar({{ json_encode($u) }})">
                                Editar
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL UNICO --}}
<div class="modal modal-blur fade" id="modal-unidad" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nueva Unidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="form-unidad" action="" method="POST">
                @csrf
                <input type="hidden" name="_method" id="method-spoof" value="POST">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Nombre de la Unidad</label>
                        <input type="text" name="nombre" id="input-nombre" class="form-control" placeholder="Ej: Miligramos por Litro" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Símbolo</label>
                                <input type="text" name="simbolo" id="input-simbolo" class="form-control" placeholder="Ej: mg/L" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Tipo</label>
                                <select name="tipo" id="select-tipo" class="form-select" required>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo }}">{{ $tipo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary ms-auto">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function abrirModalCrear() {
        document.getElementById('form-unidad').reset();
        document.getElementById('modal-titulo').innerText = "Nueva Unidad";
        document.getElementById('form-unidad').action = "{{ route('admin.dsh.catalogos.unidades.store') }}";
        document.getElementById('method-spoof').value = "POST";
        
        var modal = new bootstrap.Modal(document.getElementById('modal-unidad'));
        modal.show();
    }

    function abrirModalEditar(unidad) {
        document.getElementById('input-nombre').value = unidad.nombre;
        document.getElementById('input-simbolo').value = unidad.simbolo;
        document.getElementById('select-tipo').value = unidad.tipo;

        let urlUpdate = "{{ route('admin.dsh.catalogos.unidades.update', ':id') }}";
        document.getElementById('form-unidad').action = urlUpdate.replace(':id', unidad.id_unidad);
        document.getElementById('method-spoof').value = "PUT";
        document.getElementById('modal-titulo').innerText = "Editar Unidad";

        var modal = new bootstrap.Modal(document.getElementById('modal-unidad'));
        modal.show();
    }
</script>
@endsection