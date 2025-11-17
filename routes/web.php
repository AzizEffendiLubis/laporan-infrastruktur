<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route untuk Warga
    Route::middleware(['role:warga'])->group(function () {
        Route::get('laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('laporan', [LaporanController::class, 'store'])->name('laporan.store');
    });
    
    // Route untuk semua role
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
    
    // Route untuk RT dan Kelurahan
    Route::middleware(['role:rt,kelurahan'])->group(function () {
        Route::post('laporan/{laporan}/update-status', [LaporanController::class, 'updateStatus'])
             ->name('laporan.update-status');
    Route::get('/laporan/{id}', [LaporanController::class, 'show'])->name('laporan.show');
    });
});
