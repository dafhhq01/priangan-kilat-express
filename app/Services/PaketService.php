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

        //  Hitung ongkir dan biaya cod via OngkirService
        $beratKg = (float) $data['berat_kg'];
        $beratTagih = $this->ongkirService->beratTagih($beratKg);
        $layanan = $data['layanan']; 
        $ongkir = $this->ongkirService->hitungOngkir($beratTagih, $tarifPerKg, $layanan);
        $nilaiCod = (int) ($data['nilai_cod'] ?? 0);
        $biayaCod = $this->ongkirService->biayaCod($nilaiCod);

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
            $biayaCod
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
                'berat_tagih' => $beratTagih,
                'perlu_verifikasi' => false,
                'layanan' => $layanan,
                'tarif_per_kg' => $tarifPerKg,
                'ongkir' => $ongkir,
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
