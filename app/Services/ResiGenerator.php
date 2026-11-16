<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\ResiHarian;
use Carbon\CarbonInterface;

class ResiGenerator
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function buat(CarbonInterface $tanggal): string
    {
        $tanggalStr = $tanggal->toDateString(); // Format: YYYY-MM-DD
        $prefix = 'PKE-' . $tanggal->format('ymd') . '-';

        // Kunci baris hari ini agar dua request bersamaan tidak mendapat nomor urut yang sama
        $resiHarian = ResiHarian::where('tanggal', $tanggalStr)
            ->lockForUpdate()
            ->first();

        if (! $resiHarian) {
            // Cek nomor terbesar yang sudah ada di tabel pakets untuk hari ini (jaga-jaga data historis)
            $resiTerakhir = Paket::where('no_resi', 'like', $prefix . '%')
                ->orderByDesc('no_resi')
                ->value('no_resi');

            $nomorAwal = 0;
            if ($resiTerakhir) {
                $nomorAwal = (int) substr($resiTerakhir, -4);
            }

            $resiHarian = ResiHarian::create([
                'tanggal' => $tanggalStr,
                'nomor_terakhir' => $nomorAwal,
            ]);

            // Kunci ulang baris yang baru dibuat
            $resiHarian = ResiHarian::where('tanggal', $tanggalStr)
                ->lockForUpdate()
                ->first();
        }

        $nomorBerikutnya = $resiHarian->nomor_terakhir + 1;

        $resiHarian->update([
            'nomor_terakhir' => $nomorBerikutnya,
        ]);

        return $prefix . str_pad((string) $nomorBerikutnya, 4, '0', STR_PAD_LEFT);
    }
}
