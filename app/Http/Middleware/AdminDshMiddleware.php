<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDshMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Verificar login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Validación usando los campos en MAYÚSCULAS de tu BD
        // 42 = ID del rol 'admin-dsh' (según tu depuración)
        // 1  = ID del rol Administrador (asumiendo estándar)
        
        if ($user->ROL_ID == 42 || $user->ROL_ID == 1) {
            return $next($request);
        }

        // 3. Si no cumple, rechazar acceso
        abort(403, 'No tienes permisos para acceder al Módulo DSH. (Tu ROL_ID es: ' . $user->ROL_ID . ')');
    }
}