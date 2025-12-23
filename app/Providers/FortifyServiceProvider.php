<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\Menu;
use App\Models\Parametro;
use App\Models\Perfiles;
use App\Models\Privilegio;
use App\Models\RolPrivilegio;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use App\Models\Usuario;
use App\Models\NotificacionEmail;
use App\Models\Tecnicos;
use App\Models\FormatoCorreo;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailMailable;
use App\Http\Controllers\usuarioCont;
use Illuminate\Support\Facades\Http;

class FortifyServiceProvider extends ServiceProvider {
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot() {

        Fortify::loginView(function () {
            $ipaddress = getHostByName(php_uname());
            Log::info($ipaddress);
            return view('auth.login2');
        });


        Fortify::authenticateUsing(function (Request $request) {

            Log::info('probando logeo');

            $usuario = Usuario::where('USUA_LOGIN', $request->email)->where('TIPO_ID','I')->join('rol','rol.ROL_ID','usuario.ROL_ID')->select('usuario.*','ROL_NOMBRE')->first();
            $ip = $request->ip();
            $userAgent = $request->header('User-Agent');
            $deviceToken = $request->cookie('device_token');
            Log::info($deviceToken);

            //calculamos ip_publica
           try {
                // Intentar obtener la IP con un tiempo de espera corto (ej. 3 segundos)
                $response = Http::timeout(3)->get('http://checkip.amazonaws.com/');
                $ip_publica = $response->successful() ? $response->body() : '127.0.0.1';
            } catch (\Exception $e) {
                // Si falla (sin internet), usar una IP por defecto
                $ip_publica = '127.0.0.1';
            }

            if ($usuario && $usuario->USUA_ACTIVO == 1 && Hash::check($request->password, $usuario->USUA_PASS)) {

                $usuarioController = app(usuarioCont::class);

                if(is_null($usuario->CONTROL_ALERTA) && !is_null($usuario->VERIFICADO)) {
                    $usuarioController->correoAlertaInicioSesion($usuario->USUA_ID);

                    $usuario->CONTROL_ALERTA = 1;
                    $usuario->save();
                }

                    //MANEJANDO VERIFICACION//
                        if(is_null($usuario->CODIGO_VERIFICACION) || $usuario->ULTIMO_USER_AGENT !== $userAgent || (!session('partial_auth') && $deviceToken !== $usuario->DEVICE_TOKEN_USER)) {

                            $codigoVerificacion = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);
                            $usuario->CODIGO_VERIFICACION = $codigoVerificacion ; //password_hash($codigoVerificacion, PASSWORD_DEFAULT);
                            $usuario->ULTIMO_USER_AGENT = $userAgent;
                            $usuario->IP_PUBLICA = $ip_publica;
                            $usuario->ULTIMA_IP_INGRESO = $ip;
                            $usuario->save();

                            //obtener template de intento de inicio de sesión
                            $Template = $this->GetTemplateEmail(58);
                            $TemplateCuerpo = $Template->FORC_FORMATO;
                            $Asunto = $Template->FORC_ASUNTO;

                            //obtener nota confidencial
                            $TemplateNote = $this->GetTemplateEmail(2);
                            $templateConfidencialNote = $TemplateNote->FORC_FORMATO;

                            //construir cuerpo del correo y hacer envío
                            $TemplateCuerpo = str_replace(["#usuario","#CONFIRMACION"],[$usuario->USUA_NOMBRE, $codigoVerificacion], $TemplateCuerpo);
                            $TemplateHtml = $this->GetTemplateEmail(3)->FORC_FORMATO;
                            $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
                            EnviarCorreo($usuario->USUA_LOGIN,$Asunto, $TemplateHtml);
                            Log::info("Terminando comprobación");

                            // Guardar la autenticación parcial
                            session(['partial_auth' => $usuario->USUA_ID]);

                            return redirect()->route('usuario.verificacion');

                        }

                        // Lógica de configuración de sesión
                           $this->setUserSession($request, $usuario);
                           return $usuario;

                    //MANEJANDO VERIFICACION//

            }
                   return false;

        });



        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }


    function GetTemplateEmail($IdFormato) {
        return FormatoCorreo::where('FORC_ACTIVO',1)->where('FORC_ID', $IdFormato)->select('*')->first();
    }


    private function setUserSession(Request $request, $usuario) {
        $Menu = Menu::where('USUA_ID', $usuario->USUA_ID)->whereNotNull('MENU_PADRE')
                    ->join('menu_rol', 'menu_rol.MENU_ID', 'menu.MENU_ID')
                    ->join('rol', 'rol.ROL_ID', 'menu_rol.ROL_ID')
                    ->join('usuario', 'usuario.ROL_ID', 'rol.ROL_ID')
                    ->orderBy('MENU_PADRE')
                    ->orderBy('menu.MENU_ID')
                    ->select('menu.*')
                    ->get();

        $Privilegios = RolPrivilegio::where('ROL_ID', $usuario->ROL_ID)->get();
        $Tecnico = Tecnicos::where('USUA_ID', $usuario->USUA_ID)->where('TECN_ACTIVO', 1)->get();

        if (count($Tecnico) > 0) {
            $request->session()->put('TECN_ID', $Tecnico[0]->TECN_ID);
            $request->session()->put('Tecnicos-User', array_column($Tecnico->toArray(), 'TECN_ID'));
            $request->session()->put('id_grupo', $Tecnico[0]->GRUE_ID);
        } else {
            $request->session()->put('TECN_ID', 0);
            $request->session()->put('id_grupo', 0);
        }

        $request->session()->put('Menu', $Menu);
        $request->session()->put('user-info', $usuario);
        $request->session()->put('url_docs', Parametro::find(3)->PARA_VALOR);
        $request->session()->put('docs-titular', Parametro::find(5)->PARA_VALOR . '/');
        $request->session()->put('privilegios', array_column($Privilegios->toArray(), 'PRIV_ID'));
        $request->session()->put('urls', array_column($Menu->toArray(), 'MENU_URL'));
        $request->session()->put('url_start', 'inicio');
        $request->session()->put('perfil_usuario', 'Administrador');
        $request->session()->put('perfil_nombre', $usuario->ROL_NOMBRE);
        $request->session()->put('perfil_id', $usuario->ROL_ID);
        $request->session()->put('nombre_usuario', $usuario->USUA_NOMBRE);
        $request->session()->put('correo_usuario', $usuario->USUA_LOGIN);
        $request->session()->put('id_usuario', $usuario->USUA_ID);
        $request->session()->put('id_grupo', $usuario->USUA_ID);
        Log::info($usuario);
    }


}
