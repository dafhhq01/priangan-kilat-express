<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.cek-paket');
})->name('beranda');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'halamanLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/ganti-password', [AuthController::class, 'halamanGantiPassword'])->name('password.edit');
    Route::put('/ganti-password', [AuthController::class, 'gantiPassword'])->name('password.update');
});

Route::middleware(['auth', 'wajib.ganti.password'])->group(function () {
    
    Route::middleware('peran:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
        Route::get('/paket/create', [PaketController::class, 'create'])->name('paket.create');
        Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
        Route::get('/paket/{paket}', [PaketController::class, 'show'])->name('paket.show');
    });

    Route::middleware('peran:manajer')->group(function () {
        Route::get('/manajer/dashboard', function () {
            return view('manajer.dashboard');
        })->name('manajer.dashboard');
    });

    Route::middleware('peran:kurir')->group(function () {
        Route::get('/kurir/tugas', function () {
            return view('kurir.tugas');
        })->name('kurir.tugas');
    });

});