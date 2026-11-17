<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\ImporController;
use App\Http\Controllers\KurirTugasController;
use App\Http\Controllers\CekResiController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\ManajerController;
use App\Models\Paket;
use App\Models\Kurir;
use App\Models\Pelanggan;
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
            $ringkasan = [
                'diterima' => Paket::where('status', 'Diterima')->count(),
                'transit' => Paket::where('status', 'Transit')->count(),
                'dikirim' => Paket::where('status', 'Dikirim')->count(),
                'gagal_kirim' => Paket::where('status', 'Gagal Kirim')->count(),
                'perlu_verifikasi' => Paket::where('perlu_verifikasi', true)->count(),
                'cod_belum_setor_paket' => Paket::where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNull('disetor_at')
                    ->count(),
                'cod_belum_setor_nominal' => (int) Paket::where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNull('disetor_at')
                    ->sum('nilai_cod'),
                'kurir_aktif' => Kurir::where('aktif', true)->count(),
                'total_pelanggan' => Pelanggan::count(),
            ];

            $paketPerluTindakan = Paket::with('kurir')
                ->where(function ($q) {
                    $q->where('perlu_verifikasi', true)
                    ->orWhere('status', 'Gagal Kirim');
                })
                ->orderByDesc('updated_at')
                ->limit(8)
                ->get();

            return view('admin.dashboard', compact('ringkasan', 'paketPerluTindakan'));
        })->name('admin.dashboard');

        Route::get('/admin/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan.index');
        Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])->name('admin.pelanggan.create');
        Route::post('/admin/pelanggan', [PelangganController::class, 'store'])->name('admin.pelanggan.store');
        Route::get('/admin/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])->name('admin.pelanggan.edit');
        Route::put('/admin/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('admin.pelanggan.update');

        Route::get('/admin/kurir', [KurirController::class, 'index'])->name('admin.kurir.index');
        Route::get('/admin/kurir/create', [KurirController::class, 'create'])->name('admin.kurir.create');
        Route::post('/admin/kurir', [KurirController::class, 'store'])->name('admin.kurir.store');
        Route::get('/admin/kurir/{kurir}/edit', [KurirController::class, 'edit'])->name('admin.kurir.edit');
        Route::put('/admin/kurir/{kurir}', [KurirController::class, 'update'])->name('admin.kurir.update');
        Route::patch('/admin/kurir/{kurir}/toggle-status', [KurirController::class, 'toggleStatus'])->name('admin.kurir.toggle-status');
        Route::patch('/admin/kurir/{kurir}/reset-password', [KurirController::class, 'resetPassword'])->name('admin.kurir.reset-password');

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
        Route::get('/admin/tarif', [ManajerController::class, 'lihatTarifAdmin'])->name('admin.tarif.index');

        // Ganti grup Route::middleware('peran:manajer') menjadi:
        Route::middleware('peran:manajer')->group(function () {
            Route::get('/manajer/dashboard', [ManajerController::class, 'dashboard'])->name('manajer.dashboard');
            Route::get('/manajer/tarif', [ManajerController::class, 'indexTarif'])->name('manajer.tarif.index');
            Route::put('/manajer/tarif/{tarif}', [ManajerController::class, 'updateTarif'])->name('manajer.tarif.update');
            Route::get('/manajer/laporan', [ManajerController::class, 'laporan'])->name('manajer.laporan.index');
            Route::get('/manajer/pelanggan', [ManajerController::class, 'pelanggan'])->name('manajer.pelanggan.index');
            Route::get('/manajer/kurir', [ManajerController::class, 'kurir'])->name('manajer.kurir.index');
        });
    });

    Route::middleware('peran:kurir')->group(function () {
        Route::get('/tugas-saya', [KurirTugasController::class, 'index'])->name('kurir.tugas.index');
        Route::get('/tugas-saya/{id}', [KurirTugasController::class, 'show'])->name('kurir.tugas.show');
        Route::patch('/tugas-saya/{id}/terkirim', [KurirTugasController::class, 'terkirim'])->name('kurir.tugas.terkirim');
        Route::patch('/tugas-saya/{id}/gagal', [KurirTugasController::class, 'gagal'])->name('kurir.tugas.gagal');
        Route::get('/cod-saya', [KurirTugasController::class, 'cod'])->name('kurir.cod.index');
    });

});