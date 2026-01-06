<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\usuarioCont; // Importamos tu controlador para usar la función de correo

class dobleFactorAuth {
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next) {

        $user = Auth::user();

        // 1. VERIFICAR SI EL USUARIO EXISTE Y TIENE EL 2FA DESACTIVADO (0)
        // Usamos intval() por seguridad para asegurar que comparamos números
        if ($user && intval($user->USUA_DOBLE_FACTOR) === 0) {
            
            // Si el sistema le puso el "candado" de autenticación parcial, se lo quitamos
            if (session()->has('partial_auth')) {
                
                // A. Borramos la variable que bloquea la sesión
                session()->forget('partial_auth');

                // B. Marcamos como verificado en BD (Igual que hacías en verifyCode)
                $user->VERIFICADO = 1;
                $user->CONTROL_ALERTA = 1;
                
                // C. Generamos el token de dispositivo
                $newDeviceToken = Str::random(80);
                $user->DEVICE_TOKEN_USER = $newDeviceToken;
                $user->save();

                // D. Enviamos el correo de alerta de inicio de sesión
                // (Es importante que el usuario sepa que alguien entró, aunque no tenga 2FA)
                try {
                    usuarioCont::correoAlertaInicioSesion($user->USUA_ID);
                } catch (\Exception $e) {
                    // Si falla el correo, no bloqueamos el acceso, solo continuamos
                }

                // E. Generamos la cookie de seguridad para el navegador
                Cookie::queue('device_token', $newDeviceToken, 300, null, null, true, true);
            }

            // F. Dejarlo pasar (Acceso concedido)
            return $next($request);
        }

        // 2. LOGICA ORIGINAL (Para usuarios con 2FA Activado)
        // Si el usuario tiene el candado 'partial_auth', lo mandamos a verificar código
        if ($user && session()->has('partial_auth')) {
            return redirect()->route('usuario.verificacion');
        }

        return $next($request);
    }
}