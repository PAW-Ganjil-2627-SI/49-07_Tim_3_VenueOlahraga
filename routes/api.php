<?php

use App\Http\Controllers\Api\LapanganController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('lapangan', LapanganController::class);
});