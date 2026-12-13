<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarSesion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario NO está autenticado, lo redirigimos al login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Debes iniciar sesión para ver el secreto.');
        }

        // Si tiene sesión iniciada, le dejamos pasar
        return $next($request);
    }
}
