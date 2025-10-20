{{-- ========================================================================= --}}
{{-- CONTENEDOR PRINCIPAL DEL HEADER FIJO --}}
{{-- Este div envuelve todo el encabezado y lo mantiene fijo. --}}
{{-- ========================================================================= --}}
<div class="sticky-top shadow-sm bg-white">

    {{-- HEADER CON LOGO Y TÍTULO --}}
    <div class="navbar navbar-expand-md navbar-light d-print-none border-bottom py-2">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <!-- Logo del Ministerio -->
                <a href="{{ route('panel-principal') }}" class="navbar-brand d-flex align-items-center py-0 me-3">
                    <img src="{{ asset('images/ministerio.png') }}" alt="Ministerio de Medio Ambiente y Recursos Naturales" height="50" class="me-2">
                </a>

                <!-- Título del Sistema -->
                <div class="system-title">
                    <h1 class="fs-2 mb-0 d-none d-sm-block text-dark fw-bold">
                        Sistema de Evaluación Ambiental <span class="text-secondary fw-normal">(SEA)</span>
                    </h1>
                    <h2 class="fs-4 mb-0 d-block d-sm-none text-uppercase fw-bold text-dark">SEA</h2> 
                </div>
            </div>
        </div>
    </div>

    {{-- BARRA DE NAVEGACIÓN PRINCIPAL (TU MENÚ ORIGINAL) --}}
    <div class="navbar navbar-expand-md navbar-light d-print-none">
        <div class="container-fluid">
            
            {{-- Botón de hamburguesa --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Iconos de la derecha --}}
            <div class="navbar-nav flex-row order-md-last">
                <div class="d-flex justify-align-center">
                    <a onclick="printHTML()" class="btn"><img src="{{ asset('images/printer.png') }}" style="height: 25px;"></a>
                </div>
                <button href="#" class="btn border-0" onclick="MakeRequestData('{{route('notificaciones')}}', '#bigmodal-content', true, '#bigmodal-used')">
                    @php $Notificaciones = GetNotifications(); @endphp
                    <i class="fa fa-bell" aria-hidden="true"></i>
                    @if ($Notificaciones > 0)
                        <span class="badge bg-red">{{ $Notificaciones }}</span>
                    @endif
                </button>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                        <span class="avatar avatar-sm" style="background-image: url({{ asset('image/logo.svg') }})"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div>{{ Session::get('nombre_usuario') }}</div>
                            <div class="mt-1 small text-muted">{{ Session::get('perfil_nombre') }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <button class="dropdown-item" onclick="openModal('{{ route('firma.credenciales') }}','GET')" type="button"><i style="color:blue" class="fa fa-upload" aria-hidden="true"></i>&nbsp;Cargar credenciales FEC</button>
                        <a href="https://www.uanataca.com/lcmpl/reset" target="_blank" class="dropdown-item" type="button"><i style="color:blue" class="fa fa-ban" aria-hidden="true"></i>&nbsp;Desbloqueo de código pin FEC</a>
                        <a href="https://e.bcr.gob.sv:8443/es" target="_blank" class="dropdown-item" type="button"><i style="color:blue" class="fa fa-check" aria-hidden="true"></i>&nbsp;Validador de documentos FEC</a>
                        <a href="{{route('usuario.changePass')}}" class="dropdown-item" type="button"><i style="color:blue" class="fa fa-key" aria-hidden="true"></i>&nbsp;Cambiar contraseña SEA</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item" type="submit"><i style="color: red" class="fa fa-power-off" aria-hidden="true"></i>&nbsp;Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Contenedor del menú colapsable (con el botón de cierre que SÍ funciona) --}}
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="d-flex justify-content-end d-md-none p-2">
                    <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-label="Close"></button>
                </div>
                <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('panel-principal') }}">
                                <span class="nav-link-title">Inicio</span>
                            </a>
                        </li>
                        @php $started = false; @endphp
                        @foreach (Session::get('Menu') as $item)
                            @if ($item->MENU_PADRE == $item->MENU_ID)
                                @if ($started)
                                    </div></div></div></li>
                                @endif
                                @php $started = true; @endphp
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                                        <span class="nav-link-title">{{ $item->MENU_ETIQUETA }}</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        <div class="dropdown-menu-columns">
                                            <div class="dropdown-menu-column">
                            @else
                                <a class="dropdown-item" 
                                    @switch($item->MENU_TIPO)
                                        @case(0) href="{{ route($item->MENU_URL) }}" @break
                                        @case(1) target="_blank" href="{{ $item->MENU_URL }}" @break
                                        @case(2) href="#" onclick="openModal('{{ route($item->MENU_URL) }}','GET')" @break
                                        @case(3) target="_blank" href="{{ route($item->MENU_URL) }}" @break
                                    @endswitch>
                                    {{ $item->MENU_ETIQUETA }}
                                </a>
                            @endif
                            @if ($item->MENU_BAR)
                                <div class="dropdown-divider"></div>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div> {{-- Cierre del div.sticky-top --}}

<x-modal></x-modal>