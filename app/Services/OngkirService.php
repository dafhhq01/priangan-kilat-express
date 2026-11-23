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

    // Hitung berat volumetrik p x l x t / 6000
    public function beratVolumetrik(?float $panjang, ?float $lebar, ?float $tinggi): float
    {
        if (! $panjang || ! $lebar || ! $tinggi || $panjang <= 0 || $lebar <= 0 || $tinggi <= 0) {
            return 0.0;
        }

        return round(($panjang * $lebar * $tinggi) / 6000, 2);
    }

    // Ambil paling gede antara berat asli sama berat volumetrik, minimal 1 kg
    public function beratTagih(float $beratAktual, float $beratVolumetrik = 0.0): int
    {
        $beratTerpakai = max($beratAktual, $beratVolumetrik);

        return max(1, (int) ceil($beratTerpakai));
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

    // Asuransi opsional 0,5% dari nilai barang, dibuletin ke atas
    public function biayaAsuransi(int $nilaiBarang, bool $pakaiAsuransi): int
    {
        if (! $pakaiAsuransi || $nilaiBarang <= 0) {
            return 0;
        }

        return (int) ceil($nilaiBarang * 0.005);
    }
}
