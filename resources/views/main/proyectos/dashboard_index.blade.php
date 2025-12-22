@extends('layouts.template')
@section('pretittle', 'Menú Principal')
@section('tittle', 'Panel de Control')

@section('scripts')
    {{-- Este script es importante para forzar el cambio de contraseña la primera vez --}}
    @if (Session::get('user-info') && Session::get('user-info')->USUA_CAMBIO_PASS)
        <script>
            function verPass(item = 'pass') {
                var input = document.getElementById(item);
                if (input.type == 'password') {
                    input.type = "text";
                } else {
                    input.type = "password";
                }
            }

            function ChangePass() {
                if ($('#pass').val() != $('#rpass').val()) {
                    $('#respuesta').html('Las contraseñas no coinciden');
                    return;
                }
                MakeRequestData('{{ route('change-pass') }}', '', true, '', 'POST', 3, '#formpass', true);
            }

            Alerts.fire({
                html: $('#contentpass').html(),
                allowOutsideClick: false,
                allowEscapeKey: false,
                showCloseButton: false,
                showCancelButton: false,
                showConfirmButton: false,
            })
        </script>
    @endif

    <script>
        // Limpiamos el contenido del modal de contraseña para que no se duplique en el DOM
        $('#contentpass').html('');
    </script>
@endsection

@section('content')
    {{-- DIV OCULTO PARA EL MODAL DE CAMBIO DE CONTRASEÑA --}}
    <div class="d-none" hidden id="contentpass">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Cambio de contraseña requerido</div>
            </div>
            <p class="text-center p-2">Por su seguridad, es necesario que establezca una nueva contraseña para continuar.</p>
            <p class="mx-3" style="color: red;"> La contraseña debe tener entre (6-12) caracteres, incluyendo almenos una mayúscula, almenos una minúscula y números, también, incluir cualquiera de estos caracteres especiales <strong>@#$</strong></p>
            <form action="" id="formpass" class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nueva Contraseña</label>
                    <div class="input-group input-group-flat">
                        <input type="password" class="form-control"  pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[!%^&*_=+\-]).{6,12}$" name="pass" id="pass" required>
                        <span class="input-group-text">
                            <button class="btn border-0" type="button" onclick="verPass('pass')"><i class="fas fa-eye"></i></button>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar Contraseña</label>
                    <div class="input-group input-group-flat">
                        <input type="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[ !%^&*_=+\-]).{6,12}$" name="rpass" id="rpass" required>
                        <span class="input-group-text">
                            <button class="btn border-0" type="button" onclick="verPass('rpass')"><i class="fas fa-eye"></i></button>
                        </span>
                    </div>
                </div>
                <div class="text-danger" id="respuesta"></div>
            </form>
            <div class="card-footer text-end">
                <button class="btn colorSea text-white" onclick="ChangePass()">
                    <i class="fas fa-save"></i> &nbsp; Guardar y Continuar
                </button>
            </div>
        </div>
    </div>


    {{-- ========================================================================= --}}
    {{-- VISTA PRINCIPAL DEL DASHBOARD CON LAS TARJETAS DINÁMICAS --}}
    {{-- ========================================================================= --}}
    <div class="row row-cards justify-content-center">

        {{-- Tarjeta para Proyectos --}}
        @if(Auth::user()->can('dashboard-ver-proyectos') || Auth::user()->ROL_ID == 42)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('proyectos') }}" class="text-decoration-none">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-folder-open icon-feature icon-primary"></i>
                            <h3 class="card-title mb-2">Gestión de Proyectos</h3>
                            <p class="text-muted">Acceda al visor de proyectos para consultar, filtrar y gestionar todas las solicitudes.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endif


            

        {{-- ========================================================= --}}
        {{-- NUEVA TARJETA: MÓDULO DSH (Gestión de Aguas)             --}}
        {{-- ========================================================= --}}
        
        {{-- Validamos si el usuario tiene el rol admin-dsh o es Super Admin --}}
       {{-- Validamos directamente el ROL_ID que viene de la BD (42 es tu rol actual) --}}
@if(Auth::user()->ROL_ID == 42 || Auth::user()->ROL_ID == 1)

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.dsh.dashboard') }}" class="text-decoration-none">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="fas fa-water icon-feature text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                    <h3 class="card-title mb-2">Administración DSH</h3>
                    <p class="text-muted">PTARs y Monitoreo</p>
                </div>
            </div>
        </a>
    </div>

@endif






        {{-- Tarjeta para Solicitar Firma --}}
       
         @if(Auth::user()->can('dashboard-ver-proyectos') || Auth::user()->ROL_ID == 42) 
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('google.docsSolicitudFirma') }}" class="text-decoration-none">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-file-upload icon-feature text-warning"></i>
                            <h3 class="card-title mb-2">Solicitar Firma</h3>
                            <p class="text-muted">Envíe documentos para que sean firmados electrónicamente por las autoridades.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endif


        {{-- Tarjeta para la Bandeja de Firmas --}}
         @if(Auth::user()->can('dashboard-ver-proyectos') || Auth::user()->ROL_ID == 42)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('google.docsParaFirma') }}" class="text-decoration-none">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-file-signature icon-feature icon-success"></i>
                            <h3 class="card-title mb-2">Bandeja de Firmas</h3>
                            <p class="text-muted">Revise y firme aquí los documentos que están esperando su aprobación.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endif


        {{-- Tarjeta para Asistente de IA (Icono reemplazado por imagen) --}}
        @can('dashboard-usar-asistente-ia')
        <div class="col-md-6 col-lg-4">
            <a href="https://usea.ambiente.gob.sv/aiagents/category" class="text-decoration-none" target="_blank" rel="noopener noreferrer">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            {{-- Imagen personalizada logo_IA.png con tamaño ajustado --}}
                            <img src="{{ asset('images/logo_IA.png') }}" alt="Asistente IA" class="icon-feature" style="width: 30px; height: 30px; margin-bottom: 10px;">
                            <h3 class="card-title mb-2">Asistente de Categorización</h3>
                            <p class="text-muted">Resuelva sus dudas sobre la categorización ambiental 2025 utilizando nuestro asistente de inteligencia artificial.</p>
                        </div>
                    </div>
            </a>
        </div>
        @endcan

        {{-- NUEVA TARJETA: SIMACC (Sistema de Monitoreo Ambiental y Cambio Climático) --}}
        @can('dashboard-usar-asistente-ia')
         {{-- NUEVA TARJETA: VISOR GEOPORTAL SIMACC --}}
        <div class="col-md-6 col-lg-4">
            <a href="https://simacc.ambiente.gob.sv" class="text-decoration-none" target="_blank">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        {{-- Icono que representa Geografía/Monitoreo/Mundo --}}
                        <i class="fas fa-globe-americas icon-feature text-info" style="width: 27px; height: 27px; margin-bottom: 10px;"></i> 
                        <h3 class="card-title mb-2">Visor Geoportal SIMACC</h3>
                        <p class="text-muted">Acceda al Sistema de Información y Monitoreo Ambiental y Cambio Climático para visualizar mapas y datos geográficos clave.</p>
                    </div>
                </div>
            </a>
        </div>
      @endcan      
    </div>
@endsection