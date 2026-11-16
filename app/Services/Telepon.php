<?php

namespace App\Services;

class Telepon
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function normalisasi(string $nomor): string
    {
        // Hapus spasi, tanda hubung, titik, dan kurung
        $bersih = preg_replace('/[\s\-\.\(\)]+/', '', trim($nomor));

        // Ubah awalan +62 atau 62 menjadi 0
        if (str_starts_with($bersih, '+62')) {
            $bersih = '0' . substr($bersih, 3);
        } elseif (str_starts_with($bersih, '62')) {
            $bersih = '0' . substr($bersih, 2);
        }

        return $bersih;
    }

    public static function valid(string $nomor): bool
    {
        $normal = self::normalisasi($nomor);

        // Hanya angka, diawali 08, panjang 10 sampai 13 digit
        return (bool) preg_match('/^08[0-9]{8,11}$/', $normal);
    }

    public static function samarkan(string $nomor): string
    {
        $normal = self::normalisasi($nomor);
        $panjang = strlen($normal);

        if ($panjang <= 7) {
            return $normal;
        }

        return substr($normal, 0, 7) . str_repeat('*', $panjang - 7);
    }
}
