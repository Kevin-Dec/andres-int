@extends('layouts.template')

@section('pretittle', 'Catálogos DSH')
@section('tittle', 'Gestión de Parámetros y Configuraciones')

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
                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="nav-link active">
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
    
    {{-- Mensajes de Feedback --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div>{{ session('success') }}</div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Parámetros</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-primary" onclick="abrirModalCrear()">
                    <i class="fas fa-plus me-2"></i> Nuevo Parámetro
                </button>
            </div>
        </div>

        {{-- BUSCADOR --}}
        <div class="card-body border-bottom py-3">
            <div class="d-flex">
                <div class="text-muted">
                    Total: {{ $parametros->total() }} registros
                </div>
                <div class="ms-auto text-muted">
                    Buscar:
                    <div class="ms-2 d-inline-block">
                        <form action="{{ route('admin.dsh.catalogos.parametros') }}" method="GET">
                            <div class="input-group input-group-sm">
                                <input type="text" name="busqueda" class="form-control" value="{{ request('busqueda') }}" placeholder="Nombre...">
                                <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                                @if(request('busqueda'))
                                    <a href="{{ route('admin.dsh.catalogos.parametros') }}" class="btn btn-icon" title="Limpiar"><i class="fas fa-times"></i></a>
                                @endif
                            </div>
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
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Unidad</th>
                        <th>Configuraciones</th>
                        <th class="w-1">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parametros as $p)
                    <tr>
                        <td>{{ $p->id_parametro }}</td>
                        <td class="fw-bold">{{ $p->nombre }}</td>
                        <td><span class="badge bg-secondary-lt">{{ $p->tipo }}</span></td>
                        <td>{{ $p->unidad->simbolo ?? 'S/U' }}</td>
                        <td>
                            @if($p->configuraciones->count() > 0)
                                <span class="badge bg-green">{{ $p->configuraciones->count() }} reglas</span>
                            @else
                                <span class="badge bg-orange-lt">Sin configurar</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-ghost-primary btn-sm" 
                                    onclick="abrirModalEditar({{ json_encode($p) }}, {{ json_encode($p->configuraciones) }})">
                                Editar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No se encontraron parámetros.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-muted">
                Mostrando <span>{{ $parametros->firstItem() }}</span> a <span>{{ $parametros->lastItem() }}</span> de <span>{{ $parametros->total() }}</span> registros
            </p>
            <ul class="pagination m-0 ms-auto">
               {{ $parametros->links('pagination.custom') }}
            </ul>
        </div>
    </div>
</div>

{{-- MODAL UNICO (CREAR / EDITAR) --}}
<div class="modal modal-blur fade" id="modal-parametro" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nuevo Parámetro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                {{-- FORMULARIO PRINCIPAL (PARAMETRO) --}}
                <form id="form-parametro" action="" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="method-spoof" value="POST">
                    
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label required">Nombre del Parámetro</label>
                                <input type="text" name="nombre" id="input-nombre" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label required">Tipo</label>
                                <select name="tipo" id="select-tipo" class="form-select" required>
                                    <option value="BASICO">Básico</option>
                                    <option value="ESPECIFICO">Específico</option>
                                    <option value="TRAZA">Traza</option>
                                    <option value="CAMPO">Campo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label required">Unidad de Medida</label>
                                <select name="id_unidad" id="select-unidad" class="form-select" required>
                                    @foreach($unidades as $u)
                                        <option value="{{ $u->id_unidad }}">{{ $u->nombre }} ({{ $u->simbolo }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Guardar Datos Generales</button>
                    </div>
                </form>

                {{-- SECCIÓN DE CONFIGURACIÓN (SOLO VISIBLE AL EDITAR) --}}
                <div id="seccion-configuracion" class="mt-4 border-top pt-3" style="display:none;">
                    <h4>Configuración de Muestreo</h4>
                    <p class="text-muted small">Defina dónde y cuándo se debe medir este parámetro.</p>

                    <div class="row g-2 align-items-end mb-3 bg-light p-2 rounded">
                        <div class="col">
                            <label class="form-label small">Punto</label>
                            <select id="cfg-punto" class="form-select form-select-sm">
                                <option value="ENTRADA">ENTRADA</option>
                                <option value="SALIDA">SALIDA</option>
                                <option value="LODO">LODO</option>
                                <option value="RIO">RIO</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label small">Aplica a</label>
                            <select id="cfg-ptar" class="form-select form-select-sm">
                                <option value="AMBAS">AMBAS (Ord/Esp)</option>
                                <option value="ORDINARIA">ORDINARIA</option>
                                <option value="ESPECIAL">ESPECIAL</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label class="form-label small">Obligatorio</label>
                            <select id="cfg-obligatorio" class="form-select form-select-sm">
                                <option value="1">SI</option>
                                <option value="0">NO</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-success btn-sm" onclick="agregarConfig()">
                                <i class="fas fa-plus"></i> Agregar
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Punto</th>
                                    <th>Aplica</th>
                                    <th>Obligatorio</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tabla-configuraciones">
                                {{-- Se llena con JS --}}
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    let parametroActualId = null;

    // Abrir Modal para Crear
    function abrirModalCrear() {
        document.getElementById('form-parametro').reset();
        document.getElementById('modal-titulo').innerText = "Nuevo Parámetro";
        document.getElementById('form-parametro').action = "{{ route('admin.dsh.catalogos.parametros.store') }}";
        document.getElementById('method-spoof').value = "POST";
        
        // Ocultar configuración (primero se crea el parámetro)
        document.getElementById('seccion-configuracion').style.display = 'none';
        
        var modal = new bootstrap.Modal(document.getElementById('modal-parametro'));
        modal.show();
    }

    // Abrir Modal para Editar
    function abrirModalEditar(parametro, configs) {
        parametroActualId = parametro.id_parametro;

        // Llenar formulario principal
        document.getElementById('input-nombre').value = parametro.nombre;
        document.getElementById('select-tipo').value = parametro.tipo;
        document.getElementById('select-unidad').value = parametro.id_unidad;

        // Configurar acción del form
        let urlUpdate = "{{ route('admin.dsh.catalogos.parametros.update', ':id') }}";
        document.getElementById('form-parametro').action = urlUpdate.replace(':id', parametro.id_parametro);
        document.getElementById('method-spoof').value = "PUT";
        document.getElementById('modal-titulo').innerText = "Editar Parámetro: " + parametro.nombre;

        // Mostrar sección de configuración
        document.getElementById('seccion-configuracion').style.display = 'block';
        
        // Renderizar tabla de configuraciones
        renderizarTablaConfigs(configs);

        var modal = new bootstrap.Modal(document.getElementById('modal-parametro'));
        modal.show();
    }

    // Renderizar tabla de configs
    function renderizarTablaConfigs(configs) {
        const tbody = document.getElementById('tabla-configuraciones');
        tbody.innerHTML = '';

        if(configs.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No hay reglas configuradas</td></tr>';
            return;
        }

        configs.forEach(cfg => {
            // Asegurar que el booleano se interprete bien
            let esObligatorio = (cfg.es_obligatorio == 1 || cfg.es_obligatorio === true);

            let row = `
                <tr>
                    <td>${cfg.punto_monitoreo}</td>
                    <td>${cfg.aplicacion_ptar}</td>
                    <td>${esObligatorio ? '<span class="text-danger fw-bold">SI</span>' : 'NO'}</td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-icon btn-sm" onclick="eliminarConfig(${cfg.id_config}, this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
    }

    // Agregar Configuración (AJAX)
    function agregarConfig() {
        if(!parametroActualId) return;

        const data = {
            id_parametro: parametroActualId,
            punto_monitoreo: document.getElementById('cfg-punto').value,
            aplicacion_ptar: document.getElementById('cfg-ptar').value,
            es_obligatorio: document.getElementById('cfg-obligatorio').value,
            _token: '{{ csrf_token() }}'
        };

        fetch("{{ route('admin.dsh.catalogos.config.store') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(res => {
            if(res.success) {
                // Agregar fila visualmente (sin recargar)
                const tbody = document.getElementById('tabla-configuraciones');
                if(tbody.innerHTML.includes('No hay reglas')) tbody.innerHTML = '';
                
                let esObligatorio = (res.data.es_obligatorio == 1);

                let row = `
                    <tr>
                        <td>${res.data.punto_monitoreo}</td>
                        <td>${res.data.aplicacion_ptar}</td>
                        <td>${esObligatorio ? '<span class="text-danger fw-bold">SI</span>' : 'NO'}</td>
                        <td class="text-center">
                            <button class="btn btn-danger btn-icon btn-sm" onclick="eliminarConfig(${res.data.id_config}, this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            } else {
                alert(res.error || 'Error al guardar');
            }
        })
        .catch(err => alert('Error de conexión'));
    }

    // Eliminar Configuración (AJAX)
    function eliminarConfig(id, btn) {
        if(!confirm('¿Eliminar esta regla de muestreo?')) return;

        let url = "{{ route('admin.dsh.catalogos.config.destroy', ':id') }}";
        url = url.replace(':id', id);

        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(res => {
            if(res.success) {
                btn.closest('tr').remove();
            } else {
                alert('No se pudo eliminar');
            }
        });
    }
</script>
@endsection