<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;

// Halaman utama diarahkan ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route CRUD Modul Aplikasi Kos yang diamankan dengan Middleware Auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('housekeepers', HousekeeperController::class);
    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);
    Route::resource('aset', AsetController::class);
});
