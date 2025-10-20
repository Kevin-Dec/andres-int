<!DOCTYPE html>
<html lang="en">
    <head>
        {{-- Requisito: 'layouts.header' solo debe contener CSS y metaetiquetas --}}
        @include('layouts.header')
    </head>
    <body class="antialiased theme-light">

        <div class="page">
            <!-- AQUI EL NAVBAR -->
            @include('layouts.navbar')
            <!-- FIN NAVBAR -->
            <div class="content">
                <div class="container-fluid">
                    <!--  CONTENIDO PRINCIPAL -->
                    @include('layouts.tittle')
                    <div id="contenido">
                        @yield('content')
                    </div>
                    <!-- FIN CONTENIDO PRINCIPAL -->
                </div>
                <!-- AQUI EL FOOTER -->
                @include('layouts.footer')
                <!-- FIN FOOTER -->
            </div>
        </div>

        <!-- MODALES -->
        <div class="modal modal-blur fade" id="modal-used" role="dialog" aria-hidden="true">
            <div class='modal-dialog modal-lg' role="document">
                <div class="modal-content" id="modal-content">
                </div>
            </div>
        </div>
        <div class="modal modal-blur fade" id="bigmodal-used"  role="dialog" aria-hidden="true">
            <div class='modal-dialog modal-xl' role="document">
                <div class="modal-content" id="bigmodal-content">
                </div>
            </div>
        </div>
        <!-- FIN MODALES -->

        <!--AQUI SCRIPTS -->
        {{-- Requisito: 'layouts.footers' debe cargar jQuery, luego Bootstrap 5 y el resto --}}
        @include('layouts.footers')
        @yield('scriptsPlugins')
        @yield('scripts')
        <!-- FIN SCRIPTS -->

        {{-- ========================================================== --}}
        {{-- SCRIPT EN LÍNEA CORREGIDO PARA EVITAR "$ is not a function" --}}
        {{-- ========================================================== --}}
        <script>
            // Envolvemos TODO el código en $(document).ready() para asegurar que
            // jQuery y todas las librerías estén cargadas antes de ejecutarlo.
            $(document).ready(function () {
            
                // LÓGICA DEL TEMPORIZADOR DE SESIÓN
                const sessionTimeout = 15; // 15 minutos
                let warningTime = 5;
                let timeLeft = sessionTimeout * 60;

                function updateSessionTimer() {
                    timeLeft -= 1;

                    if (timeLeft === (warningTime * 60)) {
                        Swal.fire({
                            title: '¡Advertencia!',
                            text: 'Tu sesión está por caducar. ¿Deseas continuar en la aplicación?',
                            icon: 'warning',
                            showCancelButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            confirmButtonText: 'Sí',
                            cancelButtonText: 'No'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                timeLeft = sessionTimeout * 60;
                            }
                        });
                    }

                    if (timeLeft <= 0) {
                        clearInterval(timer);
                        Swal.fire({
                            title: '¡Sesión expirada!',
                            text: 'Tu sesión ha caducado. Por favor, vuelve a iniciar sesión.',
                            icon: 'error',
                            confirmButtonText: 'Volver a iniciar sesión',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showCancelButton: false,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/login';
                            }
                        });
                    }
                }

                // Inicia el temporizador una vez que el DOM está listo
                const timer = setInterval(updateSessionTimer, 1000);

                // LÓGICA DE LOS MODALES
                $('#bigmodal-used').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    $(this).find('.selectBusqueda').select2({ dropdownParent: $(this) });
                });

                $('#modal-used').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    $(this).find('.selectBusqueda').select2({ dropdownParent: $(this) });
                });
            });
        </script>

    </body>
</html>