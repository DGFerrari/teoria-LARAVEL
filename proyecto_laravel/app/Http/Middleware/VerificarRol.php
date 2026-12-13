<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Si no está logueado, fuera
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Comprobamos si el rol del usuario está dentro de los roles permitidos
        if (in_array(Auth::user()->rol, $roles)) {
            return $next($request);
        }

        // 3. Si está logueado pero no tiene el rol adecuado, error 403 (Prohibido)
        abort(403, 'No tienes el rol necesario para acceder aquí.');
    }
}
