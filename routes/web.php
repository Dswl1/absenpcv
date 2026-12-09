<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
});

Route::middleware(['auth', 'can:admin', 'throttle:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('divisi', DivisiController::class)->except('show');
    Route::resource('anggota', UserController::class)->parameters(['anggota' => 'anggota']);
    Route::resource('kegiatan', KegiatanController::class)->except('show')->parameters(['kegiatan' => 'kegiatan']);
    Route::patch('/kegiatan/{kegiatan}/status', [KegiatanController::class, 'status'])->name('kegiatan.status');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
