<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HealthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class)->name('api.v1.health');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('api.v1.login');

    Route::middleware(['auth', 'auth.session'])->group(function (): void {
        Route::get('/me', [AuthController::class, 'me'])
            ->middleware('account.access')
            ->name('api.v1.me');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('api.v1.logout');

        Route::put('/password', [AuthController::class, 'changePassword'])
            ->middleware('account.active')
            ->name('api.v1.password');
    });
});
