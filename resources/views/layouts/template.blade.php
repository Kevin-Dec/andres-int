<!DOCTYPE html>
<html lang="en">
    <head>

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

        <!-- AQUI MODAL -->

        <!-- FIN MODAL -->

        <!--AQUI SCRIPTS -->
        @include('layouts.footers')
        @yield('scriptsPlugins')
        @yield('scripts')
        <!-- FIN SCRIPTS -->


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

        <script>
            const sessionTimeout = 15; // 20 minutos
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
                        } else {
                           // document.getElementById('logout-form').submit();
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

            // Actualiza el contador de tiempo cada segundo
            const timer = setInterval(updateSessionTimer, 1000);

            $(document).ready(function () {
                $('#bigmodal-used').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    $(this).find('.selectBusqueda').select2({ dropdownParent: $(this) }); // Asegurar select2 en el modal
                });

                $('#modal-used').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    $(this).find('.selectBusqueda').select2({ dropdownParent: $(this) }); // Asegurar select2 en el modal
                });
             });

        </script>


    </body>
</html>





