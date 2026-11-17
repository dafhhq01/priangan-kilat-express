<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Paket;

class CekResiController extends Controller
{
    public function index(Request $request)
    {
        $resiInput = strtoupper(trim((string) $request->query('resi', '')));
        $hasil = null;
        $tidakDitemukan = false;

        if ($resiInput !== '') {
            $paket = Paket::with([
                'riwayat' => fn ($q) => $q->orderBy('id'),
            ])->where('no_resi', $resiInput)->first();

            if (! $paket) {
                $tidakDitemukan = true;
            } else {
                // Susun data aman di server: tanpa alamat, tanpa pengirim, tanpa COD, tanpa nama staf
                $hasil = [
                    'no_resi' => $paket->no_resi,
                    'tanggal_masuk' => $paket->tanggal_masuk->format('d M Y'),
                    'layanan' => strtoupper($paket->layanan),
                    'kota_tujuan' => $paket->kota_tujuan,
                    'zona' => $paket->zona,
                    'status' => $paket->status,
                    'penerima_nama' => $paket->penerima_nama,
                    'penerima_telepon_samaran' => $this->samarkanTelepon($paket->penerima_telepon),
                    'riwayat' => $paket->riwayat->map(function ($log) {
                        return [
                            'waktu' => $log->created_at->format('d/m/Y H:i'),
                            'status' => $log->status,
                            'catatan' => $this->bersihkanCatatanPublik($log->catatan, $log->status),
                        ];
                    }),
                ];
            }
        }

        return view('public.cek-paket', compact('resiInput', 'hasil', 'tidakDitemukan'));
    }

    // Penyamaran nomor telepon di server: tampilkan 4 digit awal & 4 digit akhir (contoh: 0812****5678)
    private function samarkanTelepon(?string $telepon): string
    {
        $angka = preg_replace('/\D+/', '', (string) $telepon);
        $panjang = strlen($angka);

        if ($panjang <= 4) {
            return str_repeat('*', max(4, $panjang));
        }

        if ($panjang <= 8) {
            return substr($angka, 0, 2) . str_repeat('*', $panjang - 4) . substr($angka, -2);
        }

        return substr($angka, 0, 4) . str_repeat('*', $panjang - 8) . substr($angka, -4);
    }

    // Hilangkan detail internal jika catatan menyebut nama/kode kurir atau staf
    private function bersihkanCatatanPublik(?string $catatan, string $status): string
    {
        return match ($status) {
            'Diterima' => 'Paket telah diterima di loket Priangan Kilat Express.',
            'Transit' => 'Paket sedang dalam proses transit di gudang sortir.',
            'Dikirim' => 'Paket sedang dalam proses pengantaran oleh kurir ke alamat tujuan.',
            'Terkirim' => 'Paket telah diterima oleh penerima.',
            'Gagal Kirim' => $catatan ?: 'Pengantaran belum berhasil, akan dijadwalkan ulang.',
            'Retur' => 'Paket dikembalikan ke pengirim setelah batas percobaan antar.',
            default => $catatan ?: '-',
        };
    }
}
