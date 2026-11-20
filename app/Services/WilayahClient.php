<?php

namespace App\Services;

use Illuminate\Support\Facades\Http; // Untuk get post dll
use Illuminate\Support\Facades\Log; // Simpen log di storage/log/laravel.log

class WilayahClient
{
    // Tanda layanan mati, biar ga timeout berulang di request berikutnya
    private bool $layananOffline = false;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function cariZona(string $kota): ?int // Nullable integer untuk return
    {
        // Cek request sebelumnya, kalo koneksi udah gagal, return null tanpa nunggu timeout lagi
        if ($this->layananOffline) {
            return null;
        }

        // Ilangin spasi dan awalan "Kota ", "Kab. ", atau "Kabupaten " 
        $kotaBersih = trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', trim($kota))); // ^ mencocokkan kata, s+ spasi, i case insensitif

        // Langsung return nulll kalo kosong setelah trim
        if ($kotaBersih === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('services.wilayah.url'), '/'); // rteim / biar ga double // di akhir url
        $apiKey = (string) config('services.wilayah.key');

        // Antisipasi error 500 koneksi
        try {
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
            ])
                ->connectTimeout(2) // Batasan waktu koneksi (2 detik)
                ->timeout(3) // Batasan waktu respon (3 detik)
                ->get($baseUrl . '/wilayah', [
                    'kota' => $kotaBersih,
                ]);

            //  HTTP bukan 200-299 (400 atau 401)
            if (! $response->successful()) {
                Log::warning('Layanan wilayah mengembalikan status gagal', [
                    'kota' => $kotaBersih,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $response->json(); // Ubah response ke json ke array

            // Cek respons JSON valid dan ada key zona
            if (! is_array($data) || ! array_key_exists('zona', $data) || $data['zona'] === null) {
                Log::info('Kota tidak dikenal oleh layanan wilayah', [
                    'kota' => $kotaBersih,
                ]);

                return null;
            }

            $zona = $data['zona'];

            // Validasi ulang tipe dan nilainya cuma angka 1, 2, atau 3
            if (! is_numeric($zona) || ! in_array((int) $zona, [1, 2, 3], true)) {
                Log::warning('Nilai zona dari layanan wilayah tidak valid', [
                    'kota' => $kotaBersih,
                    'zona' => $zona,
                ]);

                return null;
            }

            return (int) $zona;
        
        // Tangkap semua error koneksi (timeout, connection refused, host unreachable, dll)
        } catch (\Throwable $e) {
            // Tandai layanan sedang offline agar kota-kota berikutnya tidak perlu menunggu timeout lagi
            $this->layananOffline = true;

            Log::error('Gagal terhubung ke layanan wilayah (layanan ditandai offline untuk request ini)', [
                'kota' => $kotaBersih,
                'pesan' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
