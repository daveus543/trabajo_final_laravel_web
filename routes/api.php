<?php

use App\Http\Controllers\Api\PerfumeApiController;
use App\Http\Controllers\Api\AuthController; // <-- Asegúrate de importar tu controlador de Auth
use Illuminate\Support\Facades\Route;

// 1. Ruta pública para iniciar sesión y obtener el Token desde la API
Route::post('/login', [AuthController::class, 'login']);

// 2. Ruta protegida por el Middleware de Sanctum para los perfumes y los tests
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/perfumes', [PerfumeApiController::class, 'index']);
});