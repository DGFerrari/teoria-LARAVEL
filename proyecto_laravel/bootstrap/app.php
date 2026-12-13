<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',   // <-- registra el fichero de rutas API (prefijo /api)
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    
    // cualquier middleware que queramos que salte, lo tendremos que añadir en esta parte del código. 
    ->withMiddleware(function (Middleware $middleware): void {
        // registre del nou middleware creat
        $middleware->redirectGuestsTo('/login');
        $middleware->alias(['verificar.sesion' => \App\Http\Middleware\VerificarSesion::class, 'log.visita' => \App\Http\Middleware\RegistrarVisita::class, 'rol' => \App\Http\Middleware\VerificarRol::class,]);
        })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
