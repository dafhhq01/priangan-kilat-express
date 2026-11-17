<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class ImporAwalService
{
    /**
     * Create a new class instance.
     */
    
    public function __construct(
        private WilayahClient $wilayahClient,
        private OngkirService $ongkirService,
    ) {}

    /**
     * @return array<string, int>
     */
    public function proses(
        ?UploadedFile $fileKurir,
        ?UploadedFile $filePelanggan,
        ?UploadedFile $filePaket
    ): array {
        $hasil = [
            'kurir_diproses' => 0,
            'pelanggan_diproses' => 0,
            'paket_tersimpan' => 0,
            'duplikat_dilewati' => 0,
            'perlu_verifikasi' => 0,
            'kurir_dikosongkan' => 0,
        ];

        // Baca dan validasi header tiap CSV sebelum transaksi database dimulai
        $barisKurir = $fileKurir ? $this->bacaCsv($fileKurir, ['kode', 'nama', 'telepon'], 'kurir.csv') : [];
        $barisPelanggan = $filePelanggan ? $this->bacaCsv($filePelanggan, ['nama', 'telepon', 'alamat', 'kota'], 'pelanggan.csv') : [];
        $barisPaket = $filePaket ? $this->bacaCsv($filePaket, [
            'no_resi',
            'tanggal_terima',
            'pengirim',
            'penerima',
            'telepon_penerima',
            'kota_tujuan',
            'berat_kg',
            'layanan',
            'status',
            'kode_kurir',
            'nilai_cod',
        ], 'paket_historis.csv') : [];

        // Panggil API Pusat Wilayah di luar transaksi database (cukup 1x per kota unik)
        $cacheZona = [];
        foreach ($barisPaket as $row) {
            $kota = $this->rapikanNama($row['kota_tujuan']);
            $kunciKota = mb_strtolower($kota);

            if (! array_key_exists($kunciKota, $cacheZona)) {
                $zona = $this->wilayahClient->cariZona($kota);
                if ($zona === null) {
                    throw new RuntimeException("Gagal menentukan zona untuk kota '{$kota}' dari layanan Pusat Wilayah. Pastikan API aktif lalu ulangi impor.");
                }
                $cacheZona[$kunciKota] = $zona;
            }
        }

        // Ambil daftar tarif zona saat ini
        $tarifPerZona = TarifZona::pluck('harga_per_kg', 'zona')->all();

        DB::transaction(function () use (
            $barisKurir,
            $barisPelanggan,
            $barisPaket,
            $cacheZona,
            $tarifPerZona,
            &$hasil
        ) {
            // 1. Impor Kurir (harus pertama)
            foreach ($barisKurir as $row) {
                $kode = strtoupper(trim($row['kode']));
                $nama = $this->rapikanNama($row['nama']);
                $telepon = Telepon::normalisasi($row['telepon']);

                $kurir = Kurir::where('kode', $kode)->first();

                if ($kurir) {
                    $kurir->update([
                        'nama' => $nama,
                        'telepon' => $telepon,
                    ]);

                    if ($kurir->user) {
                        $kurir->user->update(['nama' => $nama]);
                    }
                } else {
                    $user = User::create([
                        'nama' => $nama,
                        'email' => null,
                        'password' => Hash::make('password'),
                        'peran' => 'kurir',
                        'wajib_ganti_password' => true,
                    ]);

                    Kurir::create([
                        'user_id' => $user->id,
                        'kode' => $kode,
                        'nama' => $nama,
                        'telepon' => $telepon,
                        'aktif' => true,
                        'batas_paket' => 20,
                    ]);
                }

                $hasil['kurir_diproses']++;
            }

            // 2. Impor Pelanggan (kedua)
            foreach ($barisPelanggan as $row) {
                $nama = $this->rapikanNama($row['nama']);
                $telepon = Telepon::normalisasi($row['telepon']);
                $alamat = trim($row['alamat']);
                $kota = $this->rapikanNama($row['kota']);

                Pelanggan::updateOrCreate(
                    ['telepon' => $telepon],
                    [
                        'nama' => $nama,
                        'alamat' => $alamat,
                        'kota' => $kota,
                    ]
                );

                $hasil['pelanggan_diproses']++;
            }

            // 3. Impor Paket Historis (ketiga)
            if (! empty($barisPaket)) {
                $petaPelanggan = [];
                foreach (Pelanggan::all(['id', 'nama']) as $p) {
                    $petaPelanggan[mb_strtolower(trim($p->nama))] = $p->id;
                }

                $petaKurir = Kurir::pluck('id', 'kode')
                    ->mapWithKeys(fn ($id, $kode) => [strtoupper(trim($kode)) => $id])
                    ->all();

                foreach ($barisPaket as $row) {
                    $noResi = strtoupper(trim($row['no_resi']));

                    // Lewati jika nomor resi ganda
                    if (Paket::where('no_resi', $noResi)->exists()) {
                        $hasil['duplikat_dilewati']++;
                        continue;
                    }

                    $kunciPengirim = mb_strtolower($this->rapikanNama($row['pengirim']));
                    $pelangganId = $petaPelanggan[$kunciPengirim] ?? null;

                    if (! $pelangganId) {
                        throw new RuntimeException("Pengirim '{$row['pengirim']}' pada resi {$noResi} tidak ditemukan. Impor pelanggan.csv terlebih dahulu.");
                    }

                    $kotaTujuan = $this->rapikanNama($row['kota_tujuan']);
                    $zona = $cacheZona[mb_strtolower($kotaTujuan)];
                    $tarifPerKg = (int) ($tarifPerZona[$zona] ?? 0);

                    if ($tarifPerKg <= 0) {
                        throw new RuntimeException("Tarif untuk Zona {$zona} belum tersedia di tabel tarif_zonas.");
                    }

                    $layanan = strtolower(trim($row['layanan']));
                    $status = trim($row['status']);
                    $nilaiCod = (int) trim($row['nilai_cod'] ?: '0');
                    $biayaCod = $this->ongkirService->biayaCod($nilaiCod);

                    // Cek berat kosong (perlu verifikasi Admin)
                    $beratMentah = trim((string) $row['berat_kg']);
                    if ($beratMentah === '') {
                        $beratKg = null;
                        $beratTagih = null;
                        $ongkir = 0;
                        $perluVerifikasi = true;
                        $hasil['perlu_verifikasi']++;
                    } else {
                        $beratKg = (float) $beratMentah;
                        $beratTagih = $this->ongkirService->beratTagih($beratKg);
                        $ongkir = $this->ongkirService->hitungOngkir($beratTagih, $tarifPerKg, $layanan);
                        $perluVerifikasi = false;
                    }

                    // Paket berstatus Diterima dan Transit belum memiliki kurir
                    $kurirId = null;
                    if (in_array($status, ['Diterima', 'Transit'], true)) {
                        if (trim((string) $row['kode_kurir']) !== '') {
                            $hasil['kurir_dikosongkan']++;
                        }
                    } else {
                        $kodeKurir = strtoupper(trim((string) $row['kode_kurir']));
                        $kurirId = $petaKurir[$kodeKurir] ?? null;
                    }

                    $tanggalMasuk = trim($row['tanggal_terima']);
                    $disetorAt = $status === 'Terkirim' ? $tanggalMasuk . ' 17:00:00' : null;

                    $paket = Paket::create([
                        'pelanggan_id' => $pelangganId,
                        'kurir_id' => $kurirId,
                        'pencatat_id' => null,
                        'penyetor_id' => null,
                        'disetor_at' => $disetorAt,
                        'no_resi' => $noResi,
                        'tanggal_masuk' => $tanggalMasuk,
                        'penerima_nama' => $this->rapikanNama($row['penerima']),
                        'penerima_telepon' => Telepon::normalisasi($row['telepon_penerima']),
                        'penerima_alamat' => null,
                        'kota_tujuan' => $kotaTujuan,
                        'zona' => $zona,
                        'zona_manual' => false,
                        'berat_kg' => $beratKg,
                        'berat_tagih' => $beratTagih,
                        'perlu_verifikasi' => $perluVerifikasi,
                        'layanan' => $layanan,
                        'tarif_per_kg' => $tarifPerKg,
                        'ongkir' => $ongkir,
                        'nilai_cod' => $nilaiCod,
                        'biaya_cod' => $biayaCod,
                        'status' => $status,
                        'jumlah_gagal' => 0,
                    ]);

                    PaketRiwayat::create([
                        'paket_id' => $paket->id,
                        'status_dari' => null,
                        'status' => $status,
                        'pelaku_id' => null,
                        'pelaku_peran' => 'sistem',
                        'kurir_tujuan_id' => $kurirId,
                        'catatan' => 'Data awal hasil impor CSV.',
                        'created_at' => $tanggalMasuk . ' 08:00:00',
                    ]);

                    $hasil['paket_tersimpan']++;
                }
            }
        });

        return $hasil;
    }

    /**
     * @param array<int, string> $headerWajib
     * @return array<int, array<string, string>>
     */
    private function bacaCsv(UploadedFile $file, array $headerWajib, string $labelFile): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        if (! $handle) {
            throw new RuntimeException("Tidak dapat membaca berkas {$labelFile}.");
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);
            throw new RuntimeException("Berkas {$labelFile} kosong atau format CSV tidak valid.");
        }

        // Bersihkan karakter UTF-8 BOM jika ada
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($col) => trim((string) $col), $header);

        if ($header !== $headerWajib) {
            fclose($handle);
            throw new RuntimeException("Kolom pada slot {$labelFile} tidak sesuai. Pastikan berkas tidak tertukar.");
        }

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if ($row === [null] || count($row) < count($headerWajib)) {
                continue;
            }
            $rows[] = array_combine($headerWajib, array_slice($row, 0, count($headerWajib)));
        }

        fclose($handle);

        return $rows;
    }

    private function rapikanNama(string $teks): string
    {
        $bersih = preg_replace('/\s+/', ' ', trim($teks));

        return Str::title(Str::lower((string) $bersih));
    }

}
