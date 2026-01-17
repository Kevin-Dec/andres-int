@extends('layouts.template')
@section('pretittle', 'Gestión de Proyectos')
@section('tittle', $Titulo)

@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>

    {{-- Lógica de Cambio de Contraseña --}}
    @if (Session::get('user-info')->USUA_CAMBIO_PASS)
        <script>
            function verPass(item = 'pass') {
                var input = document.getElementById(item);
                input.type = (input.type === 'password') ? 'text' : 'password';
            }

            function ChangePass() {
                if($('#pass').val() != $('#rpass').val()){
                    $('#respuesta').html('<i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden').slideDown();
                    return;
                }
                MakeRequestData('{{route('change-pass')}}', '', true, '', 'POST', 3, '#formpass', true);
            }

            $(document).ready(function() {
                Alerts.fire({
                    html: $('#contentpass').html(),
                    showCloseButton: false,
                    showCancelButton: false,
                    showConfirmButton: false,
                    width: '600px',
                    allowOutsideClick: false
                });
            });
        </script>
    @endif

    {{-- Lógica del Buscador y Filtros AJAX --}}
    <script>
        $(document).ready(function() {
            
            // Función centralizada para construir la URL de búsqueda
            function obtenerUrlBusqueda() {
                let estado = $('#estado').val() || 0;
                let actividad = $('#actividad').val() || 0;
                let fecha = $('#fecha-dato').val() || 0;
                let categoria = $('#categoria').val() || 0;
                
                return `{{ route('proyectos.buscador') }}/${estado}/${actividad}/${fecha}/${categoria}`;
            }

            // Detectar cambios en los selectores y fecha
            $('body').on('change', '.item-busqueda', function() {
                if ($(this).attr('id') === 'fecha') {
                    let valFecha = $(this).val();
                    $('#fecha-dato').val(valFecha === '' ? 0 : valFecha);
                }
                // Recarga solo el TBODY
                Buscador(obtenerUrlBusqueda(), '#TBodyProyectos', '#buscar', 13);
            });

            // Detectar escritura en el buscador (con pequeño delay para rendimiento)
            let timeout = null;
            $('body').on('input', '#buscar', function() {
                clearTimeout(timeout);
                let _this = $(this);
                timeout = setTimeout(function () {
                    // Recarga solo el TBODY
                    BuscadorGeneral(obtenerUrlBusqueda(), '#TBodyProyectos', '#buscar', 13);
                }, 500);
            });
        });
    </script>
@endsection

@section('content')

    {{-- Formulario Oculto (Modal) Cambio Contraseña --}}
    <div class="d-none" id="contentpass">
        <div class="card border-0 shadow-none">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">Actualizar Contraseña</h4>
            </div>
            <div class="card-body p-4 text-start">
                <p class="small text-muted mb-3">La contraseña debe tener entre 6-12 caracteres, mayúsculas, minúsculas, números y un carácter especial (@#$).</p>
                <form id="formpass">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[!%^&*_=+\-]).{6,12}$" name="pass" id="pass" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="verPass('pass')"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[!%^&*_=+\-]).{6,12}$" name="rpass" id="rpass" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="verPass('rpass')"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="text-danger fw-bold" id="respuesta"></div>
                </form>
                <div class="d-grid mt-3">
                    <button class="btn btn-primary" onclick="ChangePass()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="col-12">
        @csrf
        
        <div class="card shadow-sm border-0 rounded-3">
            
            {{-- 1. HEADER: Título, Buscador y Botón de Acción Principal --}}
            <div class="card-header bg-white py-3">
                <div class="row w-100 align-items-center g-3 m-0">
                    
                    {{-- Título --}}
                    <div class="col-lg-3 col-md-12">
                        <h3 class="card-title text-primary fw-bold mb-0">
                            <i class="fas fa-list me-2"></i>Listado de Proyectos
                        </h3>
                    </div>

                    {{-- Buscador Central (Corregido) --}}
                    <div class="col-lg-6 col-md-8">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            {{-- ps-5 da espacio para el icono, rounded-3 es borde sutil --}}
                            <input type="text" name="buscar" id="buscar" class="form-control ps-5 rounded-3" placeholder="Buscar por nombre, titular o ID...">
                        </div>
                    </div>

                    {{-- Botón de Acción (Pendientes) --}}
                    <div class="col-lg-3 col-md-4 text-end">
                        @if (in_array(26, Session::get('privilegios')))
                            @if (Session::get('filtroPendienteAsignacion'))
                                {{-- ESTADO ACTIVO (Naranja) --}}
                                <button class="btn btn-warning text-dark w-100 position-relative shadow-sm border fw-bold" 
                                        onclick="MakeRequestData('{{ route('cambiar-pendiente-asignacion') }}', '', true, '', 'POST', 1, '', true, false, ['Tipo/0'])"
                                        title="Filtro Activo: Clic para ver todos">
                                    <i class="fas fa-check-circle me-2"></i> Pendientes Asig.
                                    
                                    @if(isset($pendientesCount) && $pendientesCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                                            {{ $pendientesCount }}
                                        </span>
                                    @endif
                                </button>
                            @else
                                {{-- ESTADO INACTIVO (Gris/Blanco) --}}
                                <button class="btn btn-white w-100 position-relative shadow-sm border" 
                                        onclick="MakeRequestData('{{ route('cambiar-pendiente-asignacion') }}', '', true, '', 'POST', 1, '', true, false, ['Tipo/1'])"
                                        title="Clic para ver pendientes">
                                    <i class="fas fa-filter me-2 text-muted"></i> Pendientes Asig.
                                    
                                    @if(isset($pendientesCount) && $pendientesCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                                            {{ $pendientesCount }}
                                        </span>
                                    @endif
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. FILTROS AVANZADOS (Barra Gris) --}}
            <div class="card-body bg-light border-bottom border-top py-3">
                <div class="row g-3">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1">Estado General</label>
                        <select id="estado" class="form-select form-select-sm item-busqueda">
                            <option value="0" selected>Todos</option>
                            @foreach ($estados as $item)
                                <option value="{{$item->ESTG_ID}}">{{$item->ESTG_NOMBRE}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1">Actividad Actual</label>
                        <select id="actividad" class="form-select form-select-sm item-busqueda">
                            <option value="0" selected>Todas</option>
                            @foreach ($actividades as $item)
                                <option value="{{$item->ACTI_ID}}">{{$item->ACTI_NOMBRE}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1">Categoría</label>
                        <select id="categoria" class="form-select form-select-sm item-busqueda">
                            <option value="0" selected>Todas</option>
                            @foreach ($categorias as $item)
                                <option value="{{$item->CATE_ID}}">{{$item->CATE_NOMBRE}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1">Fecha Actividad</label>
                        <input type="date" class="form-control form-control-sm item-busqueda" id="fecha">
                        <input type="hidden" id="fecha-dato" value="0">
                    </div>
                </div>
            </div>

            {{-- 3. TABLA DE RESULTADOS --}}
            {{-- IMPORTANTE: La etiqueta TABLE y THEAD están AQUÍ. data.blade.php solo tiene TRs --}}
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table text-nowrap" id="data-table">
                    <thead class="bg-light-blue text-white text-uppercase small">
    <tr>
        <th class="ps-3 py-3" style="border-top-left-radius: 4px;">ID</th>
        <th class="py-3">Fecha Ingreso</th>
        <th class="py-3">Proyecto / Titular</th>
        <th class="py-3">Estado / Actividad</th>
        <th class="py-3">Última Act.</th>
        <th class="py-3">Clasificación</th> {{-- Columna Fusionada --}}
        <th class="text-end pe-3 py-3" style="border-top-right-radius: 4px;">Acciones</th>
    </tr>
</thead>
                    <tbody id="TBodyProyectos" class="contentPager" link="#TBodyProyectos">
                        @include('main.proyectos.data')
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i> Sistema de Evaluación Ambiental
                </span>
            </div>

        </div>
    </div>


    <style>
    /* Estilos Light (Fondo pastel + Texto oscuro) */
    .bg-blue-lt { background-color: #e8f1ff; color: #0054a6; border: 1px solid #cce0ff; }
    .bg-azure-lt { background-color: #e5f7ff; color: #0077b6; border: 1px solid #b8e6ff; }
    .bg-purple-lt { background-color: #f3e5f5; color: #6f42c1; border: 1px solid #e1bee7; }
    .bg-success-lt { background-color: #e6f8e9; color: #2fb344; border: 1px solid #c3e6cb; }
    .bg-danger-lt { background-color: #ffeaea; color: #d63939; border: 1px solid #f5c6cb; }
    .bg-primary-lt { background-color: #e6f0ff; color: #0056b3; }
    .bg-secondary-lt { background-color: #f8f9fa; color: #666; border: 1px solid #ddd; }
    
    /* Ajuste de Badges */
    .badge { 
        font-weight: 600; 
        letter-spacing: 0.5px; 
        padding: 5px 8px;
    }
</style>
@endsection