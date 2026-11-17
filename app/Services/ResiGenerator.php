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
        // Ubah format objek ke yyyy-mm-dd
        $tanggalStr = $tanggal->toDateString(); 
        // Ambil 2 digit tahun, bulan, tanggal
        $prefix = 'PKE-' . $tanggal->format('ymd') . '-';

        // Kunci baris hari ini agar dua request bersamaan tidak mendapat nomor urut yang sama untuk penggunaan di DB:transaction
        $resiHarian = ResiHarian::where('tanggal', $tanggalStr)
            ->lockForUpdate()
            ->first();

        if (! $resiHarian) {
            // Cek resi sudah ada di tabel pakets untuk hari ini, takut ada data hasil impor
            $resiTerakhir = Paket::where('no_resi', 'like', $prefix . '%')
                ->orderByDesc('no_resi')
                ->value('no_resi');

            $nomorAwal = 0;
            // Ambil 4 digit paling belakang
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

        // Increment resi
        $nomorBerikutnya = $resiHarian->nomor_terakhir + 1;

        $resiHarian->update([
            'nomor_terakhir' => $nomorBerikutnya,
        ]);

        // Format 4 digit dengan 3 digit 0 didepan nya
        return $prefix . str_pad((string) $nomorBerikutnya, 4, '0', STR_PAD_LEFT);
    }
}
