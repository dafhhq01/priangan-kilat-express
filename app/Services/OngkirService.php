<?php

namespace App\Services;

class OngkirService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function beratTagih(float $berat): int
    {
        return max(1, (int) ceil($berat));
    }

    public function hitungOngkir(int $beratTagih, int $tarifPerKg, string $layanan): int
    {
        $reguler = $beratTagih * $tarifPerKg;

        if (strtolower($layanan) === 'express') {
            return (int) ceil(($reguler * 3) / 2);
        }

        return $reguler;
    }

    public function biayaCod(int $nilaiCod): int
    {
        if ($nilaiCod <= 0) {
            return 0;
        }

        $biaya = (int) ceil($nilaiCod * 0.02);

        return max(2000, $biaya);
    }
}
