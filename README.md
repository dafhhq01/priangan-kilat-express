# Priangan Kilat Express

## 1. Ringkasan

Web ekspedisi yang dibangun menggunakan framework Laravel, dibuat untuk penggunaan sistem ekspedisi yang memiliki 1 hub di Bandung Raya untuk user dari mulai admin, manajer sampai ke kurir, dengan masalah utama pencatatan yang masih manual dan sebagai penyelesaian, sistem yang saat ini dibangun tetep mempertahankan alur bisnis yang sudah dibangun oleh pemilik ekspedisi saat ini

dengan detail alur : 
- Pelanggan (pengirim) datang membawa paket dengan detail yang diminta admin seperti alamat, nama, no telepon penerima
- Admin menginput paket yang diserahkan oleh pelanggan (pengirim) kedalam sistem dengan detail yang sudah disebut
- Admin engecek kurir aktif dengan jumlah paket dikirim kurang dari 20 
- Admin menugaskan kurir dengan kriteria diatas
- Kurir mengecek paket yang hari ini ditugaskan atau berstatus dikirim, untuk mengirimkan paket

## 2. Teknologi

**Bahasa pemrograman** : PHP, HTML, CSS, JS, Blade Templating Engine

**Framework** : Laravel 13

**Database** : Mysql

**Tampilan** : Tailwind CSS

**Aplikasi APK** : Tidak dibuat

#### Pertimbangan :

Dengan mempertimbangkan kemampuan, kesanggupan, dan waktu pengerjaan, projek ini difokuskan untuk sepenuhnya berjalan di web

---

## 3. Cara Menjalankan Server

Petunjuk ini disusun untuk lingkungan **Linux** (dapat diadaptasi untuk Windows / macOS).

### Prasyarat:
- PHP minimal 8.2 
- Composer
- Server MySQL / MariaDB
- Node.js & NPM

### Langkah-langkah:

1. **Clone dan Masuk ke Direktori Proyek**:
   ```bash
   cd /home/user/Documents/priangan-kilat-express
   ```

2. **Salin Konfigurasi Environment**:
   ```bash
   cp .env.example .env
   ```

3. **Konfigurasi Database & Layanan Pusat Wilayah di `.env`**:
   Buka file `.env` dan sesuaikan koneksi database serta kredensial API Pusat Wilayah:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=priangan_kilat_express
   DB_USERNAME=root
   DB_PASSWORD=

   # Integrasi Layanan Pusat Wilayah
   WILAYAH_SERVICE_URL=http://localhost:8001
   WILAYAH_SERVICE_KEY=api-key-pusat-wilayah
   ```

4. **Instal Dependensi**:
   ```bash
   composer install
   npm install && npm run build
   ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Jalankan Migrasi Database & Seeder Awal**:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Perintah di atas akan mengeksekusi migrasi tabel dan mengisi akun awal (Admin Loket & Manajer Operasional) serta tarif dasar zona 1, 2, dan 3.*

7. **Impor Data Awal CSV (Melalui Web)**:
   - Jalankan server: `php artisan serve`
   - Buka peramban di `http://127.0.0.1:8000/login`
   - Login sebagai Admin (`admin@gmail.com` / `password`)
   - Buka menu **Impor Data** (`/admin/impor`)
   - Pilih berkas `kurir.csv`, `pelanggan.csv`, dan `paket_historis.csv`
   - Klik tombol **Proses Impor CSV**. Jika layanan wilayah tidak tersedia, dropdown fallback zona manual akan muncul untuk dipilih.

8. **Jalankan Seeder Demo Batas Muatan Kurir (20 Paket Dikirim)**:
   Setelah data CSV diimpor, jalankan seeder demo untuk menyiapkan kurir dengan muatan 20 paket:
   ```bash
   php artisan db:seed --class=DemoBatasKurirSeeder
   ```

---

## 4. Cara Memasang APK

## 5. Akun Uji

| Peran | Kredensial Login | Password Default | Keterangan |
|---|---|---|---|
| **Admin Loket** | `admin@gmail.com` | `password` | Input paket, penugasan kurir, retur, setoran COD, manajemen pelanggan & kurir. |
| **Manajer** | `manajer@gmail.com` | `password` | Pengaturan tarif zona, laporan keuangan & pengiriman, monitoring rekap COD. |
| **Kurir Demo (Muatan 20)** | `KUR-08` | `password` | Disiapkan khusus membawa tepat 20 paket `Dikirim` untuk pengujian batas muatan. |
| **Kurir Operasional Lain** | `KUR-01` s.d. `KUR-07` | `password` | Dibuat otomatis dari data impor kurir / seeder. |

*Catatan: Akun kurir baru yang dibuat Admin akan diwajibkan mengganti password pada saat login pertama kali (`wajib_ganti_password = true`).*

---

## 6. Letak Berkas

- **Berkas Migrasi Database**: `database/migrations/`
  - `0001_01_01_000000_create_users_table.php` (Pengguna & Peran)
  - `2026_11_13_024213_create_pelanggans_table.php` (Pelanggan)
  - `2026_11_13_024410_create_resi_harians_table.php` (Pencatat urutan resi per hari)
  - `2026_11_13_032321_create_tarif_zonas_table.php` (Tarif per kg tiap zona)
  - `2026_11_13_032457_create_kurirs_table.php` (Data kurir & batas muatan)
  - `2026_11_13_033619_create_pakets_table.php` (Tabel paket pengiriman utama)
  - `2026_11_13_034614_create_paket_riwayats_table.php` (Riwayat status & audit trail)
- **Logika Impor Data CSV**: `app/Services/ImporAwalService.php` dan `app/Http/Controllers/ImporController.php`
- **Seeder Data Awal & Demo**:
  - `database/seeders/DatabaseSeeder.php` (Akun staf admin, manajer, tarif zona)
  - `database/seeders/DemoBatasKurirSeeder.php` (Menyiapkan kurir `KUR-08` membawa tepat 20 paket Dikirim)
- **Perintah Eksekusi Seeder Demo**:
  ```bash
  php artisan db:seed --class=DemoBatasKurirSeeder
  ```

---

## 7. Keputusan Anda ("Anda Tentukan Sendiri")

1. **Penanganan Format Nomor Telepon**:
   - Seluruh nomor telepon di normalisasi melalui `App\Services\Telepon::normalisasi()`.
   - Mengubah awalan `+62` dan `62` menjadi format lokal `08...`, serta membersihkan karakter spasi, tanda kurung, titik, dan strip.
   - Nomor yang diinput pada form web divalidasi ketat: wajib numerik, diawali `08`, dan memiliki panjang 10 sampai 13 digit angka (`Telepon::valid()`).
2. **Penanganan Data Awal yang Belum Rapi (CSV)**:
   - **Resi Ganda**: Diabaikan (*skip*) jika nomor resi sudah pernah tersimpan, sehingga hanya satu data resi valid yang disimpan.
   - **Paket Tanpa Berat**: Berat diisi `null`, `berat_tagih = null`, `ongkir = 0`, dan kolom `perlu_verifikasi = true`. Admin loket disediakan fitur khusus untuk melengkapi berat paket aktual di kemudian hari.
   - **Nama & Kota Acak**: Diformat otomatis menjadi Title Case menggunakan `Str::title(Str::lower(...))` untuk standarisasi tampilan.

3. **Penyimpanan Snapshot Perubahan Harga**:
   - Nilai `tarif_per_kg` disimpan langsung pada kolom tabel `pakets` saat paket dibuat.
   - Ongkos kirim (`ongkir`) dan `biaya_cod` dihitung dan dibekukan saat input paket. Dengan demikian, perubahan tarif per zona oleh manajer di masa depan tidak akan pernah mengubah transaksi historis lama maupun laporan keuangan masa lampau.
4. **Fallback Layanan Wilayah Mati / Tidak Dikenal**:
   - Pada form input paket loket: jika API mati atau kota tidak dikenal, muncul dropdown pilihan zona manual (Zona 1, 2, atau 3) dan paket ditandai `zona_manual = true`.
   - Pada fitur impor CSV: jika API Pusat Wilayah mati atau terdapat kota-kota tujuan yang belum dikenal, sistem tidak menyamakan seluruh kota ke satu zona global, melainkan memunculkan daftar kota-kota yang belum diketahui tersebut dan memberikan dropdown pemilihan zona secara mandiri **per kota tujuan**. Berkas CSV tersimpan sementara sehingga admin tidak perlu mengunggah ulang berkas. Masing-masing paket akan diimpor sesuai zona kota yang dipilih dan ditandai `zona_manual = true`.

---

## 8. Lembar Self-Check (14 Butir Wajib Penerimaan)

| No | Butir Penerimaan | Klaim (Ya/Tidak) | Langkah Uji Singkat |
|:--:|---|:---:|---|
| **1** | Input paket (pengirim, penerima, kota tujuan, berat, layanan), nomor resi otomatis, unik, reset harian; nomor telepon divalidasi | **Ya** | Buka menu `/paket/create`, input data pengirim, penerima, nomor HP (coba isi huruf / <10 digit -> ditolak). Simpan dan pastikan resi berformat `PKE-YYMMDD-XXXX`. |
| **2** | Ongkir otomatis dari zona dan berat (dibulatkan ke atas, minimum 1 kg), Express +50%; ongkir paket lama tidak berubah bila tarif per kg zona diubah *(butir inti)* | **Ya** | Input paket berat 1.2 kg zona 1 (dibulatkan ke 2 kg x Rp8.000 = Rp16.000, express = Rp24.000). Ubah tarif zona 1 oleh Manajer menjadi Rp10.000. Cek paket lama, ongkir tetap Rp24.000. |
| **3** | Status berjenjang, loncat ditolak, Terkirim dan Retur final *(butir inti)* | **Ya** | Coba ubah Diterima langsung ke Dikirim (ditolak/tidak ada tombol). Alur wajib: Diterima -> Transit -> Dikirim -> Terkirim / Gagal Kirim -> Retur. Paket Terkirim & Retur tidak dapat diubah lagi. |
| **4** | Riwayat setiap perubahan status (waktu, pelaku: Admin atau Kurir, catatan) | **Ya** | Buka detail paket / struk. Riwayat status menampilkan log kronologis berisi status asal, status baru, nama & peran pelaku, catatan, serta timestamp waktu. |
| **5** | Gagal kirim maksimal 2 kali; setelah gagal kedua, kirim ulang ditolak dan status berikutnya hanya Retur (diubah Admin) | **Ya** | Kurir tandai Gagal Kirim 1x -> Admin tugaskan ulang -> Kurir tandai Gagal Kirim 2x -> Form penugasan terkunci dan hanya muncul tombol proses Retur. |
| **6** | Penugasan ke kurir (status menjadi Dikirim), batas 20 paket berstatus Dikirim per kurir pada saat yang sama; kurir nonaktif tidak bisa ditugaskan | **Ya** | Tugaskan paket ke kurir `KUR-08` yang sudah memiliki 20 muatan aktif -> Sistem menolak dengan pesan kuota penuh. Nonaktifkan kurir -> kurir tidak muncul/ditolak saat penugasan. |
| **7** | Cek resi publik tanpa login, telepon disamarkan di server | **Ya** | Buka halaman beranda (`/`) tanpa login, masukkan nomor resi. Nomor telepon penerima tersamar dari server (contoh: `0812345****`), alamat lengkap, nilai COD & identitas petugas tidak dikirim ke klien. |
| **8** | Biaya COD 2% (minimum Rp2.000) dibayar pengirim; setoran COD dicatat Admin per paket (hanya paket COD Terkirim, tidak dua kali); rekap COD per kurir belum/sudah disetor (di laporan Manajer) | **Ya** | Buat paket COD Rp50.000 (biaya COD Rp2.000) & Rp200.000 (biaya COD Rp4.000). Kurir selesaikan Terkirim. Admin buka `/paket/setoran-cod` untuk mencatat setoran (tidak bisa disetor ulang). Manajer melihat rekap COD per kurir. |
| **9** | Laporan pengiriman dan pendapatan per zona per periode (menurut tanggal masuk); hak akses: tarif hanya bisa diubah Manajer, laporan hanya Manajer, data pelanggan dan kurir hanya diubah Admin | **Ya** | Login Manajer -> buka `/manajer/laporan`, filter tanggal, cek rekap status dan omzet per zona. Coba buka `/manajer/tarif` dengan akun Admin -> Ditolak (403 Forbidden). Coba ubah kurir dengan Manajer -> Ditolak. |
| **10** | Data awal CSV diimpor: resi ganda menjadi satu, paket tanpa berat bertanda "perlu verifikasi", telepon dirapikan | **Ya** | Impor berkas CSV di `/admin/impor`. Resi ganda terdeteksi dan dilewati; paket tanpa berat ditandai "perlu verifikasi"; nomor HP dengan format `+62` atau spasi dinormalisasi menjadi `08...`. |
| **11** | Integrasi Pusat Wilayah (dengan API key), fallback zona manual bila layanan mati atau kota tidak dikenal | **Ya** | Matikan service wilayah atau ubah `WILAYAH_SERVICE_URL` ke port salah di `.env`. Input paket atau impor CSV -> Form otomatis menampilkan dropdown pilihan zona manual dan paket ditandai `zona_manual`. |
| **12** | Akun kurir lengkap: dibuat Admin, login dengan kode kurir (KUR-01 dst.), password minimal 8 karakter, wajib ganti password saat login pertama, ganti password, lupa password direset Admin, logout | **Ya** | Admin membuat kurir baru. Kurir login via web dengan kode `KUR-XX` -> Diarahkan langsung ke halaman ganti password bawaan sebelum dapat mengakses menu tugas. Admin dapat mereset password kurir. |
| **13** | Kurir melihat paket berstatus Dikirim yang ditugaskan kepadanya dan mengubahnya menjadi Terkirim atau Gagal Kirim dengan catatan; paket kurir lain tidak bisa dibuka atau diubah | **Ya** | Login kurir `KUR-01`, buka `/tugas-saya`. Hanya paket miliknya yang tampil. Ubah status jadi Gagal Kirim (wajib isi alasan). Coba akses URL paket milik kurir lain (`/tugas-saya/{id_lain}`) -> Ditolak (404/403). |
| **14** | Kurir melihat paket COD berstatus Terkirim yang diantarnya dan total nilai COD yang belum disetor | **Ya** | Login kurir, buka menu `/cod-saya`. Ditampilkan daftar paket COD Terkirim yang diantarkannya beserta kalkulasi total uang COD yang belum disetor dan sudah disetor ke kantor. |

---

## 9. Belum Selesai / Keterbatasan

1. **Aplikasi Mobile Android (APK)**: Sesuai kesepakatan perubahan teknis, sistem tidak menyediakan file build `.apk` Android, dan semua butir nya dikerjakan merupakan website.
2. **Fitur Tambahan Opsional (O1 sampai. O5)**: Fitur nilai tambah (perhitungan volumetrik, premi asuransi 0.5%, laporan performa rasio kurir, penanda paket tertahan 3 hari transit, dan reset password via email) tidak dibuat.
3. **Penyimpanan Berkas CSV**: Berkas CSV dibaca baris per baris (*stream* via `fgetcsv`) untuk disimpan ke database. Berkas unggahan hanya disimpan sementara di `storage/app/temp_impor/{session_id}` selama proses verifikasi zona manual berlangsung, dan otomatis dihapus permanen (`File::deleteDirectory`) setelah impor selesai atau dibatalkan.

---

## 10. Referensi dan Bantuan

### Dokumentasi Resmi Laravel
Sebagai sumber utama yang untuk pencarian cara penggunaan framework dan pencarian syntax

### Dokumentasi Resmi Tailwind CSS

Sebagai sumber utama untuk pencarian cara penggunaan dan pencarian syntax

### Claude
Sebagai asisten yang membantu memahami lebih dalam logika bisnis dan perancangan alur sesuai butir soal

### Gemini
Sebagai asisten untuk membantu hal hal yang lebih ringan pencarian syntax

### Beberapa hal yang diubah

1. Perancangan usecase diagram, masalah pewarisan dari admin ke manager, hasil setelah nya jadi tidak mewarisi satu sama lain karena memiliki kepentingan yang berbeda di sistem

2. Awal nya ingin menggunakan private di atribute tapi karena eloquen orm jadi semua nya dipastikan public dan bisa di panggil di fungsi lain

3. Penambagan tabel penanda password, karena sebelumnya user ga punya tabel penanda password udah di ubah atau belum

4. User pencatat paket bisa jadi opsional kalo kasus nya import data csv yang ga ada data pencatat nya, kecuali penyetor langsung (admin)

5. Penambahan pembersih kota, kab atau kabupaten di service WilayahClient menggunakan trim

6. Membantu nemerjemahkan kebutuhan menjadi code yang benar benar belum dipahami dan dipelajari
