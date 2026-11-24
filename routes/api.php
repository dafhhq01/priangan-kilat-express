<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\KurirApiController;

// Publik (Login & Reset Password Email O5)
Route::post('/login', [KurirApiController::class, 'login']);
Route::post('/lupa-password', [KurirApiController::class, 'lupaPassword']);
Route::post('/reset-password-email', [KurirApiController::class, 'resetPasswordEmail']);

// Terproteksi Token Sanctum Kurir
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/ganti-password', [KurirApiController::class, 'gantiPassword']);
    Route::put('/profil/email', [KurirApiController::class, 'updateEmail']);
    Route::post('/logout', [KurirApiController::class, 'logout']);

    Route::get('/tugas-saya', [KurirApiController::class, 'tugasSaya']);
    Route::get('/tugas-saya/{id}', [KurirApiController::class, 'detailTugas']);
    Route::patch('/tugas-saya/{id}/terkirim', [KurirApiController::class, 'terkirim']);
    Route::patch('/tugas-saya/{id}/gagal', [KurirApiController::class, 'gagal']);

    Route::get('/cod-saya', [KurirApiController::class, 'codSaya']);
});
