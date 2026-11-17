<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kurir;
use App\Models\Paket;
use App\Services\PaketService;
use App\Models\PaketRiwayat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KurirTugasController extends Controller
{
    // Helper internal untuk mengambil profil kurir dari user yang sedang login
    private function kurirLogin(): Kurir
    {
        return Kurir::where('user_id', Auth::id())->firstOrFail();
    }

    // Halaman /tugas-saya: daftar paket Dikirim milik kurir ini saja
    public function index()
    {
        $kurir = $this->kurirLogin();

        // 1. Tugas aktif yang sedang dibawa kurir
        $pakets = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->where('status', 'Dikirim')
            ->orderBy('tanggal_masuk')
            ->get();

        // 2. Paket yang sudah selesai diproses kurir (Terkirim / Gagal Kirim)
        $riwayatTugas = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->whereIn('status', ['Terkirim', 'Gagal Kirim'])
            ->latest('updated_at')
            ->take(15)
            ->get();

        return view('kurir.tugas.index', compact('kurir', 'pakets', 'riwayatTugas'));
    }

    // Halaman detail paket milik kurir (paket milik kurir lain menghasilkan 404)
    public function show($id)
    {
        $kurir = $this->kurirLogin();

        $paket = Paket::with([
            'pengirim',
            'riwayat' => fn ($q) => $q->orderBy('id'),
            'riwayat.pelaku',
        ])->findOrFail($id);

        if ((int) $paket->kurir_id !== (int) $kurir->id) {
            abort(404);
        }

        return view('kurir.tugas.show', compact('kurir', 'paket'));
    }

    // Aksi Kurir: Tandai paket Terkirim
    public function terkirim(Request $request, $id, PaketService $paketService)
    {
        $kurir = $this->kurirLogin();
        $paket = Paket::findOrFail($id);

        if ((int) $paket->kurir_id !== (int) $kurir->id) {
            abort(404);
        }

        if ($paket->status !== 'Dikirim') {
            return back()->with('error', "Status paket saat ini '{$paket->status}', tidak bisa ditandai Terkirim.");
        }

        $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $catatan = trim((string) $request->catatan) ?: 'Paket telah diterima oleh penerima.';

        DB::transaction(function () use ($paket, $user, $kurir, $catatan) {
            $status_lama = $paket->status;

            $paket->update([
                'status' => 'Terkirim',
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $status_lama,
                'status' => 'Terkirim',
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $kurir->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('kurir.tugas.index')
            ->with('success', "Paket {$paket->no_resi} berhasil ditandai Terkirim.");
    }

    // Aksi Kurir: Tandai paket Gagal Kirim (catatan wajib diisi)
    public function gagal(Request $request, $id, PaketService $paketService)
    {
        $kurir = $this->kurirLogin();
        $paket = Paket::findOrFail($id);

        if ((int) $paket->kurir_id !== (int) $kurir->id) {
            abort(404);
        }

        if ($paket->status !== 'Dikirim') {
            return back()->with('error', "Status paket saat ini '{$paket->status}', tidak bisa dicatat Gagal Kirim.");
        }

        $request->validate([
            'catatan' => 'required|string|max:255',
        ], [
            'catatan.required' => 'Catatan alasan gagal kirim wajib diisi.',
        ]);

        $user = Auth::user();
        $gagal_ke = $paket->jumlah_gagal + 1;
        $catatan = "Gagal kirim ke-{$gagal_ke}: " . trim($request->catatan);

        DB::transaction(function () use ($paket, $user, $kurir, $gagal_ke, $catatan) {
            $status_lama = $paket->status;

            $paket->update([
                'status' => 'Gagal Kirim',
                'jumlah_gagal' => $gagal_ke,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => $status_lama,
                'status' => 'Gagal Kirim',
                'pelaku_id' => $user->id,
                'pelaku_peran' => $user->peran,
                'kurir_tujuan_id' => $kurir->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('kurir.tugas.index')
            ->with('success', "Paket {$paket->no_resi} dicatat Gagal Kirim.");
    }

    // Halaman /cod-saya: daftar paket COD Terkirim & total belum disetor
    public function cod()
    {
        $kurir = $this->kurirLogin();

        $paketCod = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->latest('updated_at')
            ->get();

        $totalBelumDisetor = $paketCod
            ->whereNull('disetor_at')
            ->sum('nilai_cod');

        $totalSudahDisetor = $paketCod
            ->whereNotNull('disetor_at')
            ->sum('nilai_cod');

        return view('kurir.cod.index', compact(
            'kurir',
            'paketCod',
            'totalBelumDisetor',
            'totalSudahDisetor'
        ));
    }
}
