<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaketRequest;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Services\PaketService;
use Illuminate\Http\Request;
use RuntimeException;
use App\Models\Kurir;
use App\Models\PaketRiwayat;
use App\Models\TarifZona;
use App\Services\OngkirService;
use App\Services\ResiGenerator;
use App\Services\Telepon;
use App\Services\WilayahClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $query = Paket::with(['pengirim', 'kurir'])->latest('id');

        if ($request->filled('resi')) {
            $query->where('no_resi', 'like', '%' . trim($request->resi) . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->input('filter') === 'tertahan') {
            $query->where('status', 'Transit')
                  ->where('updated_at', '<=', now()->subDays(3));
        }

        $pakets = $query->paginate(10)->withQueryString();

        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('admin.paket.create', compact('pelanggans'));
    }

    public function store(StorePaketRequest $request, PaketService $paketService)
    {
        try {
            // Ambil data yang udah di validasi di StorePaketRequest dan ambil user sebagai pencatat
            $paket = $paketService->buat($request->validated(), $request->user());

            return redirect()
                ->route('paket.show', $paket)
                ->with('success', 'Paket berhasil dicatat dengan resi ' . $paket->no_resi);
        } catch (RuntimeException $e) {
            if ($e->getMessage() === 'ZONA_MANUAL_DIPERLUKAN') {
                return back()
                    ->withInput()
                    ->with('perlu_zona_manual', true)
                    ->withErrors([
                        'zona_manual' => 'Kota tujuan tidak dikenal atau layanan wilayah sedang mati. Silakan pilih zona secara manual.',
                    ]);
            }

            throw $e;
        }
    }

    public function show(Paket $paket)
    {
        // Akses ke tabel lain diluar paket
        $paket->load(['pengirim', 'kurir', 'riwayat.pelaku', 'riwayat.kurirTujuan']);

        return view('admin.paket.show', compact('paket'));
    }

    public function edit(int $id)
    {
        $paket = Paket::with([
            'pengirim',
            'kurir',
            'riwayat' => fn ($q) => $q->orderBy('id'),
            'riwayat.pelaku',
            'riwayat.kurirTujuan',
        ])->findOrFail($id);

        $kurirs = Kurir::where('aktif', true)
            ->withCount(['pakets as muatan_aktif_count' => fn ($q) => $q->where('status', 'Dikirim')])
            ->orderBy('kode')
            ->get();

        return view('admin.paket.edit', compact('paket', 'kurirs'));
    }

    // Ubah status diterima ke transit
    public function transit(Request $request, int $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        $paket = Paket::findOrFail($id);

        if ($paket->status !== 'Diterima') {
            return back()->with('error', "Status paket saat ini '{$paket->status}', tidak bisa diubah ke Transit.");
        }

        $user = Auth::user();
        $catatan = trim((string) $request->catatan) ?: 'Paket masuk proses transit.';

        DB::transaction(function () use ($paket, $user, $catatan) {
            $status_lama = $paket->status;

            $paket->update([
                'status' => 'Transit',
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $status_lama,
                'status' => 'Transit',
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => null,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('paket.edit', $paket->id)
            ->with('success', 'Status paket berhasil diperbarui menjadi Transit.');
    }

    // Ubah status transit atau gagal kirim ke 1 ke dikirim 
    public function tugaskan(Request $request, int $id)
    {
        $request->validate([
            'kurir_id' => 'required|exists:kurirs,id',
            'catatan' => 'nullable|string|max:255',
        ]);

        $paket = Paket::findOrFail($id);

        if (! in_array($paket->status, ['Transit', 'Gagal Kirim'], true)) {
            return back()->with('error', "Paket berstatus '{$paket->status}' tidak bisa ditugaskan ke kurir.");
        }

        if ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2) {
            return back()->with('error', 'Paket sudah gagal kirim 2 kali dan wajib diproses Retur.');
        }

        $kurir = Kurir::findOrFail($request->kurir_id);

        if (! $kurir->aktif) {
            return back()->withErrors([
                'kurir_id' => "Kurir {$kurir->nama} ({$kurir->kode}) berstatus nonaktif dan tidak dapat ditugaskan.",
            ]);
        }

        $batas_maksimal = (int) ($kurir->batas_paket ?: 20);
        $muatan_aktif = Paket::where('kurir_id', $kurir->id)
            ->where('status', 'Dikirim')
            ->count();

        if ($muatan_aktif >= $batas_maksimal) {
            return back()->withErrors([
                'kurir_id' => "Kurir {$kurir->nama} ({$kurir->kode}) sudah membawa batas maksimal {$batas_maksimal} paket aktif.",
            ]);
        }

        $user = Auth::user();
        $status_lama = $paket->status;
        $pesan_default = $status_lama === 'Gagal Kirim'
            ? "Dikirim ulang oleh kurir {$kurir->nama} ({$kurir->kode})."
            : "Ditugaskan kepada kurir {$kurir->nama} ({$kurir->kode}).";
        $catatan = trim((string) $request->catatan) ?: $pesan_default;

        DB::transaction(function () use ($paket, $kurir, $user, $status_lama, $catatan) {
            $paket->update([
                'kurir_id' => $kurir->id,
                'status' => 'Dikirim',
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $status_lama,
                'status' => 'Dikirim',
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $kurir->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('paket.edit', $paket->id)
            ->with('success', "Paket berhasil ditugaskan ke kurir {$kurir->nama} ({$kurir->kode}).");
    }

    // Ubah status gagal kirim ke 2 ke retur
    public function retur(Request $request, int $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        $paket = Paket::findOrFail($id);

        if ($paket->status !== 'Gagal Kirim' || $paket->jumlah_gagal < 2) {
            return back()->with('error', 'Retur hanya dapat dilakukan pada paket Gagal Kirim yang sudah gagal minimal 2 kali.');
        }

        $user = Auth::user();
        $catatan = trim((string) $request->catatan) ?: 'Paket dikembalikan (Retur) ke pengirim setelah 2 kali gagal kirim.';

        DB::transaction(function () use ($paket, $user, $catatan) {
            $status_lama = $paket->status;

            $paket->update([
                'status' => 'Retur',
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $status_lama,
                'status' => 'Retur',
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $paket->kurir_id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('paket.edit', $paket->id)
            ->with('success', 'Paket berhasil diproses Retur ke pengirim.');
    }


    // Halaman penugasan massal, ada keterangan paket berapa kali gagal kirim
    public function halamanPenugasan()
    {
        $pakets = Paket::with(['pengirim', 'kurir'])
            ->where(function ($q) {
                $q->where('status', 'Transit')
                  ->orWhere(function ($sub) {
                      $sub->where('status', 'Gagal Kirim')
                          ->where('jumlah_gagal', '<', 2);
                  });
            })
            ->orderBy('tanggal_masuk')
            ->get();

        $kurirs = Kurir::where('aktif', true)
            ->withCount(['pakets as muatan_aktif_count' => fn ($q) => $q->where('status', 'Dikirim')])
            ->orderBy('kode')
            ->get();

        return view('admin.paket.penugasan', compact('pakets', 'kurirs'));
    }

    // Penugasan massal ke kurir
    public function prosesPenugasanMassal(Request $request)
    {
        $request->validate([
            'kurir_id' => 'required|exists:kurirs,id',
            'paket_ids' => 'required|array|min:1',
            'paket_ids.*' => 'exists:pakets,id',
            'catatan' => 'nullable|string|max:255',
        ], [
            'kurir_id.required' => 'Silakan pilih kurir terlebih dahulu.',
            'paket_ids.required' => 'Pilih minimal satu paket untuk ditugaskan.',
        ]);

        $kurir = Kurir::findOrFail($request->kurir_id);

        if (! $kurir->aktif) {
            return back()->withErrors([
                'kurir_id' => "Kurir {$kurir->nama} ({$kurir->kode}) berstatus nonaktif.",
            ]);
        }

        $pakets = Paket::whereIn('id', $request->paket_ids)->get();

        // Pastikan semua paket yang dicentang memang valid untuk ditugaskan
        foreach ($pakets as $paket) {
            $bolehTransit = $paket->status === 'Transit';
            $bolehKirimUlang = $paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2;

            if (! $bolehTransit && ! $bolehKirimUlang) {
                return back()->with('error', "Paket {$paket->no_resi} berstatus '{$paket->status}' dan tidak bisa ditugaskan.");
            }
        }

        // Cek batas maksimal 20 paket aktif muatan sekarang + jumlah paket yang baru dicentang
        $batas_maksimal = (int) ($kurir->batas_paket ?: 20);
        $muatan_aktif = Paket::where('kurir_id', $kurir->id)
            ->where('status', 'Dikirim')
            ->count();

        if (($muatan_aktif + $pakets->count()) > $batas_maksimal) {
            $sisa_kuota = max(0, $batas_maksimal - $muatan_aktif);
            return back()->withErrors([
                'kurir_id' => "Kuota {$kurir->nama} ({$kurir->kode}) tidak cukup. Saat ini membawa {$muatan_aktif}/{$batas_maksimal} paket (sisa kuota: {$sisa_kuota}).",
            ]);
        }

        $user = Auth::user();
        $catatan_input = trim((string) $request->catatan);

        DB::transaction(function () use ($pakets, $kurir, $user, $catatan_input) {
            foreach ($pakets as $paket) {
                $status_lama = $paket->status;
                $pesan_default = $status_lama === 'Gagal Kirim'
                    ? "Dikirim ulang oleh kurir {$kurir->nama} ({$kurir->kode})."
                    : "Ditugaskan kepada kurir {$kurir->nama} ({$kurir->kode}).";

                $paket->update([
                    'kurir_id' => $kurir->id,
                    'status' => 'Dikirim',
                ]);

                PaketRiwayat::create([
                    'paket_id' => $paket->id,
                    'status_dari' => $status_lama,
                    'status' => 'Dikirim',
                    'pelaku_id' => $user->id,
                    'pelaku_peran' => $user->peran,
                    'kurir_tujuan_id' => $kurir->id,
                    'catatan' => $catatan_input ?: $pesan_default,
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('paket.penugasan')
            ->with('success', $pakets->count() . " paket berhasil ditugaskan ke kurir {$kurir->nama} ({$kurir->kode}).");
    }

    // Terima setoran cod dari kurir khusus paket cod berstatus terkirim, hanya bisa 1 kali
    public function setorCod(Request $request, int $id)
    {
        $paket = Paket::findOrFail($id);

        if ($paket->nilai_cod <= 0) {
            return back()->with('error', 'Paket ini bukan paket COD.');
        }

        if ($paket->status !== 'Terkirim') {
            return back()->with('error', 'Setoran COD hanya dapat diterima jika paket sudah berstatus Terkirim.');
        }

        if ($paket->disetor_at !== null) {
            return back()->with('error', 'Setoran COD untuk paket ini sudah pernah diterima sebelumnya.');
        }

        $user = Auth::user();
        $kurirInfo = $paket->kurir ? "{$paket->kurir->nama} ({$paket->kurir->kode})" : 'Kurir';

        DB::transaction(function () use ($paket, $user, $kurirInfo) {
            $paket->update([
                'disetor_at' => now(),
                'penyetor_id' => $user->id,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $paket->status,
                'status' => $paket->status, // Status tetep terkirim
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $paket->kurir_id,
                'catatan' => 'Setoran COD sebesar Rp' . number_format($paket->nilai_cod, 0, ',', '.') . " diterima dari {$kurirInfo}.",
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('paket.edit', $paket->id)
            ->with('success', 'Setoran COD sebesar Rp' . number_format($paket->nilai_cod, 0, ',', '.') . ' berhasil dicatat.');
    }

    // Isi berat kosong hasil impor csv | perlu_verifikasi = true
    public function lengkapiBerat(Request $request, int $id, OngkirService $ongkirService)
    {
        $request->validate([
            'berat_kg' => 'required|numeric|min:0.1|max:500',
        ], [
            'berat_kg.required' => 'Berat paket wajib diisi.',
            'berat_kg.min' => 'Berat paket minimal 0.1 kg.',
        ]);

        $paket = Paket::findOrFail($id);

        if (! $paket->perlu_verifikasi && $paket->berat_kg !== null) {
            return back()->with('error', 'Berat paket ini sudah terisi dan terverifikasi.');
        }

        $beratKg = (float) $request->berat_kg;
        $beratTagih = $ongkirService->beratTagih($beratKg, (float) ($paket->berat_volumetrik ?? 0));
        $ongkirBaru = $ongkirService->hitungOngkir($beratTagih, (int) $paket->tarif_per_kg, $paket->layanan);
        
        $user = Auth::user();

        DB::transaction(function () use ($paket, $beratKg, $beratTagih, $ongkirBaru, $user) {
            $paket->update([
                'berat_kg' => $beratKg,
                'berat_tagih' => $beratTagih,
                'ongkir' => $ongkirBaru,
                'perlu_verifikasi' => false,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $paket->status,
                'status' => $paket->status,
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $paket->kurir_id,
                'catatan' => "Berat diverifikasi Admin menjadi {$beratKg} kg (tagih {$beratTagih} kg, ongkir Rp" . number_format($ongkirBaru, 0, ',', '.') . ').',
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('paket.edit', $paket->id)
            ->with('success', "Berat paket berhasil dilengkapi ({$beratKg} kg -> tagih {$beratTagih} kg).");
    }


    // Halaman setoran cod massal & daftar paket perlu verifikasi berat
    public function halamanSetoranCod(Request $request)
    {
        $queryCod = Paket::with(['pengirim', 'kurir'])
            ->where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->whereNull('disetor_at')
            ->latest('updated_at');

        if ($request->filled('kurir_id')) {
            $queryCod->where('kurir_id', $request->kurir_id);
        }

        $paketCod = $queryCod->get();

        $paketPerluBerat = Paket::with('pengirim')
            ->where(function ($q) {
                $q->where('perlu_verifikasi', true)
                  ->orWhereNull('berat_kg');
            })
            ->latest('id')
            ->get();

        $kurirs = Kurir::orderBy('kode')->get();

        return view('admin.paket.setoran-cod', compact('paketCod', 'paketPerluBerat', 'kurirs'));
    }

    // Terima setoran cod massal
    public function prosesSetoranCodMassal(Request $request)
    {
        $request->validate([
            'paket_ids' => 'required|array|min:1',
            'paket_ids.*' => 'exists:pakets,id',
        ], [
            'paket_ids.required' => 'Pilih minimal satu paket COD yang disetor.',
        ]);

        /** @var \Illuminate\Database\Eloquent\Collection<int, Paket> $pakets */
        $pakets = Paket::with('kurir')->whereIn('id', $request->paket_ids)->get();

        foreach ($pakets as $paket) {
            /** @var Paket $paket */
            if ($paket->nilai_cod <= 0 || $paket->status !== 'Terkirim' || $paket->disetor_at !== null) {
                return back()->with('error', "Paket {$paket->no_resi} tidak valid atau sudah pernah disetor sebelumnya.");
            }
        }

        $user = Auth::user();
        $totalNominal = $pakets->sum('nilai_cod');

        DB::transaction(function () use ($pakets, $user) {
            foreach ($pakets as $paket) {
                /** @var Paket $paket */
                $kurirInfo = $paket->kurir ? "{$paket->kurir->nama} ({$paket->kurir->kode})" : 'Kurir';

                $paket->update([
                    'disetor_at' => now(),
                    'penyetor_id' => $user->id,
                ]);

                PaketRiwayat::create([
                    'paket_id' => $paket->id,
                    'status_dari' => $paket->status,
                    'status' => $paket->status, // Status tetep terkirim
                    'pelaku_id' => $user->id,
                    'pelaku_peran' => $user->peran,
                    'kurir_tujuan_id' => $paket->kurir_id,
                    'catatan' => 'Setoran COD sebesar Rp' . number_format($paket->nilai_cod, 0, ',', '.') . " diterima dari {$kurirInfo}.",
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('paket.setoran-cod')
            ->with('success', $pakets->count() . ' setoran COD berhasil diterima (Total: Rp' . number_format($totalNominal, 0, ',', '.') . ').');
    }
}
