<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use Illuminate\Support\Facades\DB;

class ManajerController extends Controller
{
    public function dashboard()
    {
        $bulanIniAwal = now()->startOfMonth()->toDateString();
        $hariIni = now()->toDateString();

        $totalPaketBulanIni = Paket::whereBetween('tanggal_masuk', [$bulanIniAwal, $hariIni])->count();
        $pendapatanBulanIni = (int) Paket::whereBetween('tanggal_masuk', [$bulanIniAwal, $hariIni])
            ->selectRaw('COALESCE(SUM(ongkir + biaya_cod + biaya_asuransi), 0) as total')
            ->value('total');

        $codBelumDisetor = (int) Paket::where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->whereNull('disetor_at')
            ->sum('nilai_cod');

        $codSudahDisetor = (int) Paket::where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->whereNotNull('disetor_at')
            ->sum('nilai_cod');

        $tarifs = TarifZona::orderBy('zona')->get();

        return view('manajer.dashboard', compact(
            'totalPaketBulanIni',
            'pendapatanBulanIni',
            'codBelumDisetor',
            'codSudahDisetor',
            'tarifs'
        ));
    }

    // Halaman tarif untuk manajer bisa ubah
    public function indexTarif()
    {
        $tarifs = TarifZona::orderBy('zona')->get();
        return view('manajer.tarif.index', compact('tarifs'));
    }

    // Halaman tarif untuk admin read-only
    public function lihatTarifAdmin()
    {
        $tarifs = TarifZona::orderBy('zona')->get();
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function updateTarif(Request $request, TarifZona $tarif)
    {
        $validated = $request->validate([
            'harga_per_kg' => 'required|integer|min:1000|max:1000000',
        ], [
            'harga_per_kg.required' => 'Tarif per kg wajib diisi.',
            'harga_per_kg.integer' => 'Tarif per kg harus berupa angka bulat.',
            'harga_per_kg.min' => 'Tarif per kg minimal Rp1.000.',
        ]);

        $hargaLama = $tarif->harga_per_kg;
        $tarif->update([
            'harga_per_kg' => $validated['harga_per_kg'],
        ]);

        return redirect()
            ->route('manajer.tarif.index')
            ->with('success', "Tarif Zona {$tarif->zona} berhasil diperbarui dari Rp" . number_format($hargaLama, 0, ',', '.') . " menjadi Rp" . number_format($tarif->harga_per_kg, 0, ',', '.') . "/kg. Transaksi lama tetap menggunakan tarif sebelumnya.");
    }

    // Data master read-only untuk manajer
    public function pelanggan(Request $request)
    {
        $query = Pelanggan::withCount('Paket')->orderBy('nama');

        if ($request->filled('cari')) {
            $cari = trim((string) $request->cari);
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('telepon', 'like', "%{$cari}%")
                  ->orWhere('kota', 'like', "%{$cari}%");
            });
        }

        $pelanggans = $query->paginate(15)->withQueryString();

        return view('manajer.pelanggan.index', compact('pelanggans'));
    }

    public function kurir()
    {
        $kurirs = Kurir::with('user')
            ->withCount(['pakets as muatan_aktif_count' => fn ($q) => $q->where('status', 'Dikirim')])
            ->orderBy('kode')
            ->get();

        return view('manajer.kurir.index', compact('kurirs'));
    }

    // Laporan wajib manajer
    public function laporan(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        // Laporan pengiriman per status menurut tanggal_masuk pada periode laporan
        $daftarStatus = ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];
        $jumlahPerStatusRaw = Paket::whereBetween('tanggal_masuk', [$dari, $sampai])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $laporanStatus = [];
        $totalPaketPeriode = 0;
        foreach ($daftarStatus as $st) {
            $jml = (int) ($jumlahPerStatusRaw[$st] ?? 0);
            $laporanStatus[$st] = $jml;
            $totalPaketPeriode += $jml;
        }

        // Pendapatan per zona jumlah ongkir + biaya_cod + biaya_asuransi semua paket masuk pada periode laporan
        $pendapatanRaw = Paket::whereBetween('tanggal_masuk', [$dari, $sampai])
            ->select(
                'zona',
                DB::raw('COUNT(*) as total_paket'),
                DB::raw('COALESCE(SUM(ongkir), 0) as total_ongkir'),
                DB::raw('COALESCE(SUM(biaya_cod), 0) as total_biaya_cod'),
                DB::raw('COALESCE(SUM(biaya_asuransi), 0) as total_asuransi'),
                DB::raw('COALESCE(SUM(ongkir + biaya_cod + biaya_asuransi), 0) as total_pendapatan')
            )
            ->groupBy('zona')
            ->get()
            ->keyBy('zona');

        $namaZona = [
            1 => 'Zona 1 — Bandung Raya',
            2 => 'Zona 2 — Jawa Barat Lainnya',
            3 => 'Zona 3 — Luar Jawa Barat',
        ];

        $laporanZona = [];
        $grandPaketZona = 0;
        $grandOngkir = 0;
        $grandBiayaCod = 0;
        $grandAsuransi = 0;
        $grandPendapatan = 0;

        foreach ([1, 2, 3] as $z) {
            $row = $pendapatanRaw->get($z);
            $jmlPaket = (int) ($row->total_paket ?? 0);
            $ongkir = (int) ($row->total_ongkir ?? 0);
            $biayaCod = (int) ($row->total_biaya_cod ?? 0);
            $asuransi = (int) ($row->total_asuransi ?? 0);
            $pendapatan = (int) ($row->total_pendapatan ?? 0);

            $laporanZona[] = [
                'zona' => $z,
                'label' => $namaZona[$z],
                'total_paket' => $jmlPaket,
                'total_ongkir' => $ongkir,
                'total_biaya_cod' => $biayaCod,
                'total_asuransi' => $asuransi,
                'total_pendapatan' => $pendapatan,
            ];

            $grandPaketZona += $jmlPaket;
            $grandOngkir += $ongkir;
            $grandBiayaCod += $biayaCod;
            $grandAsuransi += $asuransi;
            $grandPendapatan += $pendapatan;
        }

        // Rekap cod per kurir semua paket terkirim sampai hari ini, tanpa batasan periode laporan
        $rekapCodKurir = Kurir::orderBy('kode')
            ->withSum([
                'pakets as cod_belum_setor' => fn ($q) => $q
                    ->where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNull('disetor_at'),
            ], 'nilai_cod')
            ->withSum([
                'pakets as cod_sudah_setor' => fn ($q) => $q
                    ->where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNotNull('disetor_at'),
            ], 'nilai_cod')
            ->withCount([
                'pakets as paket_cod_belum_count' => fn ($q) => $q
                    ->where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNull('disetor_at'),
                'pakets as paket_cod_sudah_count' => fn ($q) => $q
                    ->where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0)
                    ->whereNotNull('disetor_at'),
            ])
            ->get();


        // Laporan performa kurir persentase paket terkirim dan gagal pada periode laporan
        $performaKurir = Kurir::orderBy('kode')
            ->withCount([
                'pakets as jml_terkirim' => fn ($q) => $q
                    ->whereBetween('tanggal_masuk', [$dari, $sampai])
                    ->where('status', 'Terkirim'),
                'pakets as jml_gagal' => fn ($q) => $q
                    ->whereBetween('tanggal_masuk', [$dari, $sampai])
                    ->where('status', 'Gagal Kirim'),
                'pakets as jml_dikirim' => fn ($q) => $q
                    ->whereBetween('tanggal_masuk', [$dari, $sampai])
                    ->where('status', 'Dikirim'),
            ])
            ->get()
            ->map(function ($k) {
                $totalSelesai = $k->jml_terkirim + $k->jml_gagal;
                $k->persen_terkirim = $totalSelesai > 0 ? round(($k->jml_terkirim / $totalSelesai) * 100, 1) : 0;
                $k->persen_gagal = $totalSelesai > 0 ? round(($k->jml_gagal / $totalSelesai) * 100, 1) : 0;

                return $k;
            });

        $totalCodBelum = (int) $rekapCodKurir->sum('cod_belum_setor');
        $totalCodSudah = (int) $rekapCodKurir->sum('cod_sudah_setor');

        return view('manajer.laporan.index', compact(
            'dari',
            'sampai',
            'laporanStatus',
            'totalPaketPeriode',
            'laporanZona',
            'grandPaketZona',
            'grandOngkir',
            'grandBiayaCod',
            'grandAsuransi',
            'grandPendapatan',
            'rekapCodKurir',
            'performaKurir',
            'totalCodBelum',
            'totalCodSudah'
        ));
    }
}
