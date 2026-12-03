<?php

use App\EntryPoints\Rest\V1\Controller\AuthController;
use App\EntryPoints\Rest\V1\Controller\CancionController;
use App\EntryPoints\Rest\V1\Controller\DocsController;
use App\EntryPoints\Rest\V1\Controller\UsuarioController;
use Illuminate\Support\Facades\Route;

// Documentación (Swagger UI + OpenAPI)  ->  /api/docs
Route::get('docs', [DocsController::class, 'ui']);
Route::get('docs/openapi.json', [DocsController::class, 'spec']);

Route::prefix('v1')->group(function () {
    // Públicas
    Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Requieren JWT válido
    Route::middleware('jwt')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);

        // Canciones: lectura para ADMIN y USER
        Route::get('canciones', [CancionController::class, 'index']);
        Route::get('canciones/{id}', [CancionController::class, 'show']);

        // Solo ADMIN
        Route::middleware('role:ADMIN')->group(function () {
            Route::post('canciones', [CancionController::class, 'store']);
            Route::put('canciones/{id}', [CancionController::class, 'update']);
            Route::delete('canciones/{id}', [CancionController::class, 'destroy']);

            Route::get('usuarios', [UsuarioController::class, 'index']);
            Route::get('usuarios/{id}', [UsuarioController::class, 'show']);
            Route::post('usuarios', [UsuarioController::class, 'store']);
            Route::put('usuarios/{id}', [UsuarioController::class, 'update']);
            Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy']);
        });
    });
});
