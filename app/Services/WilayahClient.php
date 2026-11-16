<?php

namespace App\Services;

use Illuminate\Support\Facades\Http; // Untuk get post dll
use Illuminate\Support\Facades\Log; // Simpen log di storage/log/laravel.log

class WilayahClient
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function cariZona(string $kota): ?int // Nullable integer untuk return
    {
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
                ->connectTimeout(3) // Batasan connect
                ->timeout(5) // Batasan request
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
        
        // Tangkap semua error
        } catch (\Throwable $e) {
            // Liat koneksi putus, DNS error, atau timeout agar aplikasi tidak crash
            Log::error('Gagal terhubung ke layanan wilayah', [
                'kota' => $kotaBersih,
                'pesan' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
