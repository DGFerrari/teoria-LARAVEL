<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/secreto', function () {
    return '¡Bienvenido a la zona secreta! Estás logueado.';
})->middleware('verificar.sesion');

Route::get('/panel-admin', function () {
    return 'Hola Admin, tienes acceso total.';
})->middleware('rol:admin');

Route::get('/zona-editorial', function () {
    return 'Hola Admin o Editor, podéis publicar artículos.';
})->middleware('rol:admin,editor');

//A

Route::middleware(['verificar.sesion', 'log.visita'])->group(function () {
    Route::get('/perfil', fn() => 'Mi perfil');
    Route::get('/ajustes', fn() => 'Mis ajustes');
});

//B

Route::middleware(['log.visita', 'verificar.sesion'])->group(function () {
    Route::get('/perfil', fn() => 'Mi perfil');
    Route::get('/ajustes', fn() => 'Mis ajustes');
});