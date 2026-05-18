<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticuloController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\AuthController;

// Ruta pública para iniciar sesión y obtener el Token
Route::post('/login', [AuthController::class, 'login']);

// Rutas PROTEGIDAS por Sanctum (Solo entran usuarios con un Token válido)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('articulos', ArticuloController::class);
    Route::apiResource('categorias', CategoriaController::class);
});
