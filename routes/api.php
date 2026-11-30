<?php

declare(strict_types=1);

use App\Infrastructure\Entrypoint\Http\Controllers\Api\CalificacionController;
use App\Infrastructure\Entrypoint\Http\Controllers\Api\LoginController;
use App\Infrastructure\Entrypoint\Http\Controllers\Api\UserController;
use App\Infrastructure\Entrypoint\Http\Middleware\AuthenticateJwt;
use Illuminate\Support\Facades\Route;

Route::get('health', fn () => response()->json(['status' => 'ok']))->middleware(AuthenticateJwt::class);

Route::prefix('v1')->group(function (): void {
    Route::view('docs', 'swagger')->name('api.docs');
    Route::get('docs/openapi.json', fn () => response()->file(
        resource_path('openapi.json'), ['Content-Type' => 'application/json'],
    ))->name('api.openapi');

    Route::post('login', LoginController::class)->middleware('throttle:login');
    Route::post('users', [UserController::class, 'store'])->name('users.store');

    Route::middleware(AuthenticateJwt::class)->group(function (): void {
        Route::get('health', fn () => response()->json(['status' => 'ok']));
        Route::apiResource('users', UserController::class)->except('store');
        Route::apiResource('calificaciones', CalificacionController::class)
            ->parameters(['calificaciones' => 'calificacion']);
    });
});
