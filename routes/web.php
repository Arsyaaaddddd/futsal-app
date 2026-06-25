<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;

Route::resource('lapangan', LapanganController::class);

Route::get('/lapangan', [LapanganController::class, 'index']);

Route::get('/lapangan/create', [LapanganController::class, 'create']);