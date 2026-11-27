<?php

use App\Http\Controllers\Api\AsetController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\HousekeeperController;
use App\Http\Controllers\Api\KamarController;
use App\Http\Controllers\Api\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    // Endpoint autentikasi publik
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Endpoint REST API yang dilindungi token Bearer
    Route::middleware('auth.api')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::apiResource('housekeepers', HousekeeperController::class);
        Route::apiResource('kamar', KamarController::class);
        Route::apiResource('penghuni', PenghuniController::class);
        Route::apiResource('aset', AsetController::class);
    });
});
