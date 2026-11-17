<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\ImporController;
use App\Http\Controllers\KurirTugasController;
use App\Http\Controllers\CekResiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CekResiController::class, 'index'])->name('beranda');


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

        Route::get('/admin/impor', [ImporController::class, 'index'])->name('admin.impor.index');
        Route::post('/admin/impor', [ImporController::class, 'store'])->name('admin.impor.store');

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
        Route::get('/paket/create', [PaketController::class, 'create'])->name('paket.create');
        Route::get('/paket/penugasan', [PaketController::class, 'halamanPenugasan'])->name('paket.penugasan');
        Route::post('/paket/penugasan', [PaketController::class, 'prosesPenugasanMassal'])->name('paket.penugasan.store');
        Route::get('/paket/setoran-cod', [PaketController::class, 'halamanSetoranCod'])->name('paket.setoran-cod');
        Route::post('/paket/setoran-cod', [PaketController::class, 'prosesSetoranCodMassal'])->name('paket.setoran-cod.store');
        Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
        Route::get('/paket/{paket}', [PaketController::class, 'show'])->name('paket.show');
        Route::get('/paket/{id}/edit', [PaketController::class, 'edit'])->name('paket.edit');
        Route::patch('/paket/{id}/transit', [PaketController::class, 'transit'])->name('paket.transit');
        Route::patch('/paket/{id}/tugaskan', [PaketController::class, 'tugaskan'])->name('paket.tugaskan');
        Route::patch('/paket/{id}/retur', [PaketController::class, 'retur'])->name('paket.retur');
        Route::patch('/paket/{id}/setor-cod', [PaketController::class, 'setorCod'])->name('paket.setor-cod');
        Route::patch('/paket/{id}/lengkapi-berat', [PaketController::class, 'lengkapiBerat'])->name('paket.lengkapi-berat');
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

    Route::middleware('peran:kurir')->group(function () {
        Route::get('/tugas-saya', [KurirTugasController::class, 'index'])->name('kurir.tugas.index');
        Route::get('/tugas-saya/{id}', [KurirTugasController::class, 'show'])->name('kurir.tugas.show');
        Route::patch('/tugas-saya/{id}/terkirim', [KurirTugasController::class, 'terkirim'])->name('kurir.tugas.terkirim');
        Route::patch('/tugas-saya/{id}/gagal', [KurirTugasController::class, 'gagal'])->name('kurir.tugas.gagal');
        Route::get('/cod-saya', [KurirTugasController::class, 'cod'])->name('kurir.cod.index');
    });

});