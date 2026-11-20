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

class ZonaManualPerluDitentukanException extends RuntimeException
{
    /**
     * @param array<int, string> $daftarKota
     */
    public function __construct(
        public array $daftarKota,
        string $message = 'Sebagian kota memerlukan penentuan zona manual.'
    ) {
        parent::__construct($message);
    }
}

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
     * @param array<string, int|string> $zonaManualKota Mapping nama kota ke zona 1, 2, 3
     * @return array<string, int>
     */
    public function proses(
        ?UploadedFile $fileKurir,
        ?UploadedFile $filePelanggan,
        ?UploadedFile $filePaket,
        array $zonaManualKota = []
    ): array {
        $hasil = [
            'kurir_diproses' => 0,
            'pelanggan_diproses' => 0,
            'paket_tersimpan' => 0,
            'duplikat_dilewati' => 0,
            'perlu_verifikasi' => 0,
            'kurir_dikosongkan' => 0,
            'zona_manual' => 0,
        ];

        // Baca dan validasi header tiap csv sebelum masuk transaksi database 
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

        // Normalisasikan mapping zona manual per-kota (case-insensitive)
        $mappingZonaBersih = [];
        foreach ($zonaManualKota as $k => $z) {
            $kunci = mb_strtolower($this->rapikanNama((string) $k));
            if (in_array((int) $z, [1, 2, 3], true)) {
                $mappingZonaBersih[$kunci] = (int) $z;
            }
        }

        // Panggil api pusat wilayah di luar transaksi database per kota unik
        $cacheZona = [];
        $cacheZonaManual = [];
        $kotaGagal = [];

        foreach ($barisPaket as $row) {
            $kota = $this->rapikanNama($row['kota_tujuan']);
            $kunciKota = mb_strtolower($kota);

            if (! array_key_exists($kunciKota, $cacheZona)) {
                // Cek udah ditentuin sama admin manual per kota
                if (isset($mappingZonaBersih[$kunciKota])) {
                    $cacheZona[$kunciKota] = $mappingZonaBersih[$kunciKota];
                    $cacheZonaManual[$kunciKota] = true;
                    continue;
                }

                // Kalo belum, coba ambil dari layanan wilayah
                $zona = $this->wilayahClient->cariZona($kota);
                if ($zona !== null && in_array((int) $zona, [1, 2, 3], true)) {
                    $cacheZona[$kunciKota] = (int) $zona;
                    $cacheZonaManual[$kunciKota] = false;
                } else {
                    $kotaGagal[$kunciKota] = $kota;
                }
            }
        }

        // Jika ada kota yang belum ditentukan zonanya, lempar exception dengan daftar kota
        if (! empty($kotaGagal)) {
            throw new ZonaManualPerluDitentukanException(
                array_values($kotaGagal),
                'Sebagian kota tujuan belum dapat ditentukan zonanya dari layanan wilayah. Silakan pilih zona untuk masing-masing kota.'
            );
        }

        // Ambil daftar tarif zona saat ini
        $tarifPerZona = TarifZona::pluck('harga_per_kg', 'zona')->all();

        DB::transaction(function () use (
            $barisKurir,
            $barisPelanggan,
            $barisPaket,
            $cacheZona,
            $cacheZonaManual,
            $tarifPerZona,
            &$hasil
        ) {
            // Impor kurir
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

            // Impor pelanggan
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

            // Impor paket histori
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

                    // Lewati kalo resi ganda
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

                    // Cek berat kosong perlu verifikasi admin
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

                    // Paket status diterima dan transit belum memiliki kurir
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

                    $isZonaManual = $cacheZonaManual[mb_strtolower($kotaTujuan)] ?? false;
                    if ($isZonaManual) {
                        $hasil['zona_manual']++;
                    }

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
                        'zona_manual' => $isZonaManual,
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

                    $catatanRiwayat = $isZonaManual
                        ? "Data awal hasil impor CSV (zona manual: {$zona})."
                        : 'Data awal hasil impor CSV.';

                    PaketRiwayat::create([
                        'paket_id' => $paket->id,
                        'status_dari' => null,
                        'status' => $status,
                        'pelaku_id' => null,
                        'pelaku_peran' => 'sistem',
                        'kurir_tujuan_id' => $kurirId,
                        'catatan' => $catatanRiwayat,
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

        // Bersihin karakter UTF-8 BOM kalo ada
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
