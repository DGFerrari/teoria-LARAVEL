<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrarVisita
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Guardamos la info en storage/logs/laravel.log
        Log::info('Nueva visita registrada', [
            'url' => $request->fullUrl(),
            'ip'  => $request->ip(),
        ]);
        
        return $next($request);
    }
}
