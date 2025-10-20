<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Usuario;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Las políticas de la aplicación.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Registra cualquier servicio de autenticación / autorización.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        /**
         * Aquí definimos los "Gates" (permisos) para cada tarjeta del panel.
         * La lógica ahora está ajustada a tu tabla 'privilegio'.
         */

        // --- Gate para "Gestión de Proyectos" ---
        // Usamos el PRIV_ID 44 que encontramos en la tabla.
        Gate::define('dashboard-ver-proyectos', function (Usuario $user) {
            return in_array(44, session('privilegios', []));
        });

        // --- Gate para "Solicitar Firma" ---
        // Como no hay un privilegio específico, comprobamos si el usuario tiene acceso a la URL del menú.
        // La ruta de esta tarjeta es 'google.docsSolicitudFirma'.
        Gate::define('dashboard-solicitar-firma', function (Usuario $user) {
            return in_array('google.docsSolicitudFirma', session('urls', []));
        });

        // --- Gate para "Bandeja de Firmas" ---
        // Aplicamos la misma lógica que en el anterior, pero con su ruta correspondiente.
        // La ruta de esta tarjeta es 'google.docsParaFirma'.
        Gate::define('dashboard-firmar-documentos', function (Usuario $user) {
            return in_array('google.docsParaFirma', session('urls', []));
        });

        // --- Gate para "Asistente de Categorización (IA)" ---
        Gate::define('dashboard-usar-asistente-ia', function (Usuario $user) {
            // OPCIÓN A: Si todos los usuarios pueden verlo (RECOMENDADO si es una ayuda general).
            return true;
            
            // OPCIÓN B: Si quieres controlarlo con un privilegio que AÚN NO EXISTE.
            // Para que esto funcione, primero tendrías que crear el privilegio 47 en tu base de datos.
            // return in_array(47, session('privilegios', []));
        });
    }
}