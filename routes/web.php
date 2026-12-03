<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Landing Page Terintegrasi 4 Modul)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Autentikasi Guest
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Terproteksi Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Akses Admin & Staff
    Route::middleware('role:admin,staff')->group(function () {
        // Modul C: Pelanggan & Member (Rofiif)
        Route::resource('pelanggan', PelangganController::class)->except(['destroy']);

        // Modul A: Lapangan & Area (Adrian)
        Route::get('/daftar-lapangan', [LapanganController::class, 'index'])->name('lapangan.daftar');
        Route::get('/lapangan/tambah', [LapanganController::class, 'create'])->name('lapangan.create');
        Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
        Route::get('/lapangan/{id}/edit', [LapanganController::class, 'edit'])->name('lapangan.edit');
        Route::put('/lapangan/{id}', [LapanganController::class, 'update'])->name('lapangan.update');

        // Modul B: Rental Alat Olahraga (Aisyah)
        Route::get('/katalog', [EquipmentController::class, 'index'])->name('rental.index');
        Route::post('/tambah', [EquipmentController::class, 'store'])->name('rental.store');
        Route::post('/edit', [EquipmentController::class, 'update'])->name('rental.update');
        Route::get('/transaksi', [EquipmentController::class, 'transaksi'])->name('rental.transaksi');
        Route::post('/transaksi/tambah', [EquipmentController::class, 'storeSewa'])->name('rental.transaksi.store');
        Route::post('/transaksi/status', [EquipmentController::class, 'updateStatusSewa'])->name('rental.transaksi.status');

        // Modul D: Instruktur & Coach (Salma)
        Route::get('/coaches', [CourtController::class, 'index'])->name('coaches.index');
        Route::post('/coaches', [CourtController::class, 'store'])->name('coaches.store');
        Route::put('/coaches/{id}', [CourtController::class, 'update'])->name('coaches.update');
    });

    // Akses Admin Only (Delete / Hapus Data)
    Route::middleware('role:admin')->group(function () {
        Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
        Route::delete('/lapangan/{id}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');
        Route::post('/hapus', [EquipmentController::class, 'destroy'])->name('rental.destroy');
        Route::delete('/coaches/{id}', [CourtController::class, 'destroy'])->name('coaches.destroy');
    });
});
