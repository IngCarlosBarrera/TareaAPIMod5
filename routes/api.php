<?php
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ReviewController;

Route::post('registrar', [UsuarioController::class, 'registrar']);
Route::post('login',     [UsuarioController::class, 'ingresar']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [UsuarioController::class, 'salir']);

    Route::apiResource('articulos', ArticuloController::class);

    Route::post('articulos/{articulo}/review', [ReviewController::class, 'agregar']);

    Route::get('articulo-mejor', [ReviewController::class, 'mejorPuntuado']);
});
