<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Services\OngkirService;
use App\Services\Telepon;
use RuntimeException;

class DemoBatasKurirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/seed_paket_dikirim.csv');
        if (! file_exists($path)) {
            throw new RuntimeException("File tidak ditemukan: {$path}");
        }

        // Gunakan KUR-08 (0 paket Dikirim dari CSV historis) agar total tepat 20
        $kurir = Kurir::where('kode', 'KUR-08')->firstOrFail();
        $pengirim = Pelanggan::firstOrFail();
        $admin = User::where('peran', 'admin')->first();
        $ongkirService = app(OngkirService::class);

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle); // Lewati baris header
        $nomor = 1;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 8) {
                continue;
            }

            $data = array_combine($header, $row);
            $zona = (int) $data['zona'];
            $tarif = TarifZona::where('zona', $zona)->firstOrFail();
            $beratKg = (float) $data['berat_kg'];
            $beratTagih = $ongkirService->beratTagih($beratKg);
            $layanan = strtolower(trim($data['layanan']));
            $ongkir = $ongkirService->hitungOngkir($beratTagih, (int) $tarif->harga_per_kg, $layanan);

            $noResi = sprintf('PKE-DEMO-%04d', $nomor);

            $paket = Paket::updateOrCreate(
                ['no_resi' => $noResi],
                [
                    'pelanggan_id'     => $pengirim->id,
                    'kurir_id'         => $kurir->id,
                    'pencatat_id'      => $admin?->id,
                    'tanggal_masuk'    => '2026-11-01',
                    'penerima_nama'    => trim($data['penerima']),
                    'penerima_telepon' => Telepon::normalisasi($data['telepon_penerima']),
                    'penerima_alamat'  => trim($data['alamat_penerima']),
                    'kota_tujuan'      => trim($data['kota_tujuan']),
                    'zona'             => $zona,
                    'zona_manual'      => false,
                    'berat_kg'         => $beratKg,
                    'berat_tagih'      => $beratTagih,
                    'perlu_verifikasi' => false,
                    'layanan'          => $layanan,
                    'tarif_per_kg'     => (int) $tarif->harga_per_kg,
                    'ongkir'           => $ongkir,
                    'nilai_cod'        => 0,
                    'biaya_cod'        => 0,
                    'status'           => 'Dikirim',
                    'jumlah_gagal'     => 0,
                ]
            );

            PaketRiwayat::firstOrCreate(
                [
                    'paket_id' => $paket->id,
                    'status'   => 'Dikirim',
                ],
                [
                    'status_dari'  => 'Transit',
                    'pelaku_id'    => $admin?->id,
                    'pelaku_peran' => 'admin',
                    'kurir_tujuan_id'     => $kurir->id,
                    'catatan'      => "Data demo batas muatan 20 paket ({$kurir->kode}).",
                    'created_at'   => '2026-11-01 08:00:00',
                ]
            );

            $nomor++;
        }

        fclose($handle);
    }
}
