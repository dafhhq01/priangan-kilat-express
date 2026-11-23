<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Services\OngkirService;
use Illuminate\Database\Seeder;

class DemoTransitTertahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $pengirim = Pelanggan::firstOrFail();
        $admin = User::where('peran', 'admin')->first();
        $ongkirService = app(OngkirService::class);

        $daftarContoh = [
            [
                'no_resi' => 'PKE-HOLD-0001',
                'penerima_nama' => 'Rina Marlina',
                'penerima_telepon' => '081234567891',
                'penerima_alamat' => 'Jl. Merdeka No. 45, Bogor Tengah',
                'kota_tujuan' => 'Bogor',
                'zona' => 2,
                'berat_kg' => 2.0,
                'layanan' => 'reguler',
                'hari_lalu' => 4,
            ],
            [
                'no_resi' => 'PKE-HOLD-0002',
                'penerima_nama' => 'Dedi Kurniawan',
                'penerima_telepon' => '081398765432',
                'penerima_alamat' => 'Jl. Ahmad Yani No. 12, Surabaya',
                'kota_tujuan' => 'Surabaya',
                'zona' => 3,
                'berat_kg' => 1.5,
                'layanan' => 'express',
                'hari_lalu' => 5,
            ],
        ];

        foreach ($daftarContoh as $item) {
            $tarif = TarifZona::where('zona', $item['zona'])->firstOrFail();
            $beratTagih = $ongkirService->beratTagih($item['berat_kg']);
            $ongkir = $ongkirService->hitungOngkir($beratTagih, (int) $tarif->harga_per_kg, $item['layanan']);
            $waktuTransit = now()->subDays($item['hari_lalu']);

            $paket = Paket::updateOrCreate(
                ['no_resi' => $item['no_resi']],
                [
                    'pelanggan_id' => $pengirim->id,
                    'kurir_id' => null,
                    'pencatat_id' => $admin?->id,
                    'tanggal_masuk' => $waktuTransit->toDateString(),
                    'penerima_nama' => $item['penerima_nama'],
                    'penerima_telepon' => $item['penerima_telepon'],
                    'penerima_alamat' => $item['penerima_alamat'],
                    'kota_tujuan' => $item['kota_tujuan'],
                    'zona' => $item['zona'],
                    'zona_manual' => false,
                    'berat_kg' => $item['berat_kg'],
                    'berat_tagih' => $beratTagih,
                    'perlu_verifikasi' => false,
                    'layanan' => $item['layanan'],
                    'tarif_per_kg' => (int) $tarif->harga_per_kg,
                    'ongkir' => $ongkir,
                    'nilai_barang' => 0,
                    'biaya_asuransi' => 0,
                    'nilai_cod' => 0,
                    'biaya_cod' => 0,
                    'status' => 'Transit',
                    'jumlah_gagal' => 0,
                ]
            );

            // Paksa updated_at mundur sesuai hari_lalu supaya tidak ketimpa timestamp sekarang
            $paket->timestamps = false;
            $paket->created_at = $waktuTransit->copy()->subHours(2);
            $paket->updated_at = $waktuTransit;
            $paket->save();

            PaketRiwayat::firstOrCreate(
                [
                    'paket_id' => $paket->id,
                    'status' => 'Diterima',
                ],
                [
                    'status_dari' => null,
                    'pelaku_id' => $admin?->id,
                    'pelaku_peran' => 'admin',
                    'catatan' => 'Paket diterima di loket.',
                    'created_at' => $waktuTransit->copy()->subHours(2),
                ]
            );

            PaketRiwayat::firstOrCreate(
                [
                    'paket_id' => $paket->id,
                    'status' => 'Transit',
                ],
                [
                    'status_dari' => 'Diterima',
                    'pelaku_id' => $admin?->id,
                    'pelaku_peran' => 'admin',
                    'catatan' => "Data demo paket tertahan {$item['hari_lalu']} hari di gudang transit.",
                    'created_at' => $waktuTransit,
                ]
            );
        }
    }
}
