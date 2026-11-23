<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaketService
{
    /**
     * Create a new class instance.
     */

    // Buat object dan masukin ke construct
    public function __construct(
        private WilayahClient $wilayahClient,
        private OngkirService $ongkirService,
        private ResiGenerator $resiGenerator,
    ) {}

    public function buat(array $data, User $pelaku): Paket // Pasti mengermbalikan model paket
    {
        $zonaManualDipilih = ! empty($data['zona_manual']);
        $zona = null;

        // Panggil WilayahClient di luar transaksi database
        if ($zonaManualDipilih) {
            $zona = (int) $data['zona_manual'];
        } else {
            $zona = $this->wilayahClient->cariZona($data['kota_tujuan']);
        }

        // Kalo API gagal / kota tidak dikenal dan Admin belum memilih zona manual
        if ($zona === null || ! in_array($zona, [1, 2, 3], true)) {
            throw new RuntimeException('ZONA_MANUAL_DIPERLUKAN');
        }

        // Ambil snapshot tarif per kg dari tabel tarif_zonas
        $tarifZona = TarifZona::where('zona', $zona)->firstOrFail();
        $tarifPerKg = (int) $tarifZona->harga_per_kg;

        // Itung berat volumetrik
        $panjang = isset($data['panjang_cm']) && $data['panjang_cm'] !== '' ? (float) $data['panjang_cm'] : null;
        $lebar = isset($data['lebar_cm']) && $data['lebar_cm'] !== '' ? (float) $data['lebar_cm'] : null;
        $tinggi = isset($data['tinggi_cm']) && $data['tinggi_cm'] !== '' ? (float) $data['tinggi_cm'] : null;

        // Itung ongkir (pake berat paling gede antara aktual vs volumetrik), cod, sama asuransi
        $beratKg = (float) $data['berat_kg'];
        $beratVolumetrik = $this->ongkirService->beratVolumetrik($panjang, $lebar, $tinggi);
        $beratTagih = $this->ongkirService->beratTagih($beratKg, $beratVolumetrik);
        $layanan = $data['layanan'];
        $ongkir = $this->ongkirService->hitungOngkir($beratTagih, $tarifPerKg, $layanan);
        $nilaiCod = (int) ($data['nilai_cod'] ?? 0);
        $biayaCod = $this->ongkirService->biayaCod($nilaiCod);

        // Hitung asuransi 0,5% kalo dicentang
        $pakaiAsuransi = ! empty($data['pakai_asuransi']);
        $nilaiBarang = $pakaiAsuransi ? (int) ($data['nilai_barang'] ?? 0) : 0;
        $biayaAsuransi = $this->ongkirService->biayaAsuransi($nilaiBarang, $pakaiAsuransi);

        $sekarang = now();

        // Simpan resi, paket, dan riwayat dalam satu transaksi database
        return DB::transaction(function () use (
            $data,
            $pelaku,
            $sekarang,
            $zona,
            $zonaManualDipilih,
            $beratKg,
            $beratTagih,
            $layanan,
            $tarifPerKg,
            $ongkir,
            $nilaiCod,
            $biayaCod,
            $panjang,
            $lebar,
            $tinggi,
            $beratVolumetrik,
            $nilaiBarang,
            $biayaAsuransi,
        ) {
            $noResi = $this->resiGenerator->buat($sekarang);

            $paket = Paket::create([
                'no_resi' => $noResi,
                'tanggal_masuk' => $sekarang->toDateString(),
                'pelanggan_id' => $data['pelanggan_id'],
                'penerima_nama' => trim($data['penerima_nama']),
                'penerima_telepon' => Telepon::normalisasi($data['penerima_telepon']),
                'penerima_alamat' => trim($data['penerima_alamat']),
                'kota_tujuan' => trim($data['kota_tujuan']),
                'zona' => $zona,
                'zona_manual' => $zonaManualDipilih,
                'berat_kg' => $beratKg,
                'panjang_cm' => $panjang,
                'lebar_cm' => $lebar,
                'tinggi_cm' => $tinggi,
                'berat_volumetrik' => $beratVolumetrik > 0 ? $beratVolumetrik : null,
                'berat_tagih' => $beratTagih,
                'perlu_verifikasi' => false,
                'layanan' => $layanan,
                'tarif_per_kg' => $tarifPerKg,
                'ongkir' => $ongkir,
                'nilai_barang' => $nilaiBarang,
                'biaya_asuransi' => $biayaAsuransi,
                'nilai_cod' => $nilaiCod,
                'biaya_cod' => $biayaCod,
                'status' => 'Diterima',
                'jumlah_gagal' => 0,
                'pencatat_id' => $pelaku->id,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => null,
                'status' => 'Diterima',
                'pelaku_id' => $pelaku->id,
                'pelaku_peran' => 'admin',
                'catatan' => $zonaManualDipilih
                    ? 'Paket diterima di loket (zona dipilih manual oleh Admin).'
                    : 'Paket diterima di loket.',
                'created_at' => $sekarang,
            ]);

            return $paket;
        });
    }
}
