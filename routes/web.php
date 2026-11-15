<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.cek-paket');
})->name('beranda');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'halamanLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', 'wajib.ganti.password'])->group(function () {
    
    Route::middleware('peran:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return 'Halaman Admin';
        })->name('admin.dashboard');
    });

    Route::middleware('peran:manajer')->group(function () {
        Route::get('/manajer/dashboard', function () {
            return 'Halaman Manajer';
        })->name('manajer.dashboard');
    });

    Route::middleware('peran:kurir')->group(function () {
        Route::get('/kurir/tugas', function () {
            return 'Tugas Kurir';
        })->name('kurir.tugas');
    });

});