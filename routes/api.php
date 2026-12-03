<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CoachController;
use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\LapanganController;
use App\Http\Controllers\Api\PelangganController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Autentikasi API (Sanctum)
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    // Modul Pelanggan (Tahap 1, 2 & 3 dengan Sanctum + Policy)
    Route::apiResource('pelanggan', PelangganController::class)
        ->only(['index', 'store', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
            ->middleware('role:admin,staff')
            ->can('update', 'pelanggan')->name('pelanggan.update');

        Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'pelanggan')->name('pelanggan.destroy');
    });

    // Modul Lapangan & Area (Adrian)
    Route::apiResource('lapangan', LapanganController::class);

    // Modul Rental Alat Olahraga (Aisyah)
    Route::apiResource('equipments', EquipmentController::class);

    // Modul Instruktur & Coach (Salma)
    Route::apiResource('coaches', CoachController::class);
});
