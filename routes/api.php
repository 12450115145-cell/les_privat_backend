<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\MapelController;
use App\Http\Controllers\Api\JadwalController;

// --- AUTH ---
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- SISWA ---
    Route::apiResource('siswa', SiswaController::class);

    // --- GURU ---
    Route::apiResource('guru', GuruController::class);

    // --- MAPEL ---
    Route::apiResource('mapel', MapelController::class);

    // --- JADWAL ---
    Route::apiResource('jadwal', JadwalController::class);
});