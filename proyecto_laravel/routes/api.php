<?php

use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API  (todas llevan automáticamente el prefijo /api)
|--------------------------------------------------------------------------
| Ver todas las rutas:  php artisan route:list
*/

// 1. RUTA BÁSICA con closure -> GET /api/saludo
Route::get('/saludo', function () {
    return response()->json(['mensaje' => 'Hola desde la API de Laravel']);
});

// 2. PARÁMETRO OBLIGATORIO -> GET /api/saludo/Ana
Route::get('/saludo/{nombre}', function (string $nombre) {
    return response()->json(['mensaje' => "Hola, $nombre"]);
});

// 3. PARÁMETRO OPCIONAL -> GET /api/despedida  o  GET /api/despedida/Ana
Route::get('/despedida/{nombre?}', function (?string $nombre = null) {
    return response()->json(['mensaje' => 'Adiós, ' . ($nombre ?? 'desconocido')]);
});

// 4. MÉTODOS HTTP distintos -> probar en Postman con GET y con POST
Route::get('/metodo', fn () => response()->json(['metodo' => 'GET']));
Route::post('/metodo', fn () => response()->json(['metodo' => 'POST']));

// 5. MIDDLEWARE (limitador): 5 peticiones por minuto -> a la 6ª devuelve 429
Route::middleware('throttle:5,1')->get('/limitada', function () {
    return response()->json(['mensaje' => 'Ruta limitada: 5 peticiones/minuto']);
});

// 6. GRUPO con prefijo y nombre -> todas las rutas empiezan por /api/v1
Route::prefix('v1')->name('v1.')->group(function () {

    // 6.1 Restricción del parámetro con where -> GET /api/v1/libros/anio/1999
    //     (GET /api/v1/libros/anio/abc  ->  404)
    Route::get('/libros/anio/{anio}', [LibroController::class, 'porAnio'])
        ->where('anio', '[0-9]{4}')
        ->name('libros.anio');

    // 6.2 ORDEN DE LAS RUTAS: "recientes" debe ir ANTES del apiResource,
    //     si no, Laravel lo interpretaría como /libros/{libro}
    Route::get('/libros/recientes', [LibroController::class, 'recientes'])
        ->name('libros.recientes');

    // 6.3 RUTA ANIDADA + route model binding -> GET /api/v1/autores/1/libros
    Route::get('/autores/{autor}/libros', [AutorController::class, 'libros'])
        ->name('autores.libros');

    // 6.4 apiResource: crea 5 rutas de golpe (index, store, show, update, destroy)
    //     ->parameters(): evita que Laravel llame al parámetro {autore}
    Route::apiResource('autores', AutorController::class)
        ->parameters(['autores' => 'autor']);
    Route::apiResource('libros', LibroController::class);
});

// 7. FALLBACK: se ejecuta cuando ninguna ruta coincide
Route::fallback(function () {
    return response()->json(['error' => 'Ruta no encontrada'], 404);
});
