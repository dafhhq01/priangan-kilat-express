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

**Aplikasi APK** : Flutter (Dart) menggunakan http dan shared_preferences

**REST API & Email Lokal** : Laravel Sanctum (token autentikasi) & Mailpit 

#### Pertimbangan :

Web desktop dibangun dengan Laravel + Tailwind CSS agar proses input loket dan laporan Manajer berjalan cepat di sisi server, sementara aplikasi kurir dibangun terpisah menggunakan Flutter agar dapat dipasang sebagai APK native Android (minimal Android 8.0 / API 26) dan berkomunikasi melalui REST API.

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

   # Server Email Tiruan Lokal (Mailpit - Opsional O5)
   MAIL_MAILER=smtp
   MAIL_HOST=127.0.0.1
   MAIL_PORT=1025
   MAIL_USERNAME=null
   MAIL_PASSWORD=null
   MAIL_ENCRYPTION=null
   MAIL_FROM_ADDRESS="no-reply@priangankilat.test"
   MAIL_FROM_NAME="Priangan Kilat Express"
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
   - Jalankan server: `php artisan serve --host=0.0.0.0 --port=8000`
Jalankan Mailpit di terminal terpisah dan buka http://127.0.0.1:8025
mailpit

   - Buka peramban di `http://127.0.0.1:8000/login`
   - Login sebagai Admin (`admin@gmail.com` / `password`)
   - Buka menu **Impor Data** (`/admin/impor`)
   - Pilih berkas `kurir.csv`, `pelanggan.csv`, dan `paket_historis.csv`
   - Klik tombol **Proses Impor CSV**. Jika layanan wilayah tidak tersedia, dropdown fallback zona manual akan muncul untuk dipilih.

8. **Jalankan Seeder Demo Batas Muatan Kurir (20 Paket Dikirim)**:
   Setelah data CSV diimpor, jalankan seeder demo untuk menyiapkan kurir dengan muatan 20 paket:
   ```bash
   php artisan db:seed --class=DemoBatasKurirSeeder
   php artisan db:seed --class=DemoTransitTertahanSeeder
   ```

---

## 4. Cara Memasang APK
Berkas instalasi Android tersedia di folder /apk pada repositori ini.

1. **Pemasangan ke Perangkat:**
   * Salin berkas .apk dari folder /apk ke HP Android (minimal Android 8.0 / API 26) lalu instal, atau seret (*drag & drop*) langsung ke jendela Android Emulator.
2. **Pengaturan Alamat Server pada APK:**
   * APK tidak bisa memanggil localhost / 127.0.0.1 dari perangkat HP. Alamat server diatur pada variabel baseUrl di mobile/lib/services/api_service.dart:
   * **Untuk Android Emulator (default build saat ini):** menggunakan http://10.0.2.2:8000/api.
   * **Untuk HP Android Fisik (satu jaringan Wi-Fi dengan laptop):** ubah baseUrl menjadi IP Wi-Fi laptop (contoh: http://192.168.1.15:8000/api), jalankan flutter build apk --release di folder mobile/, lalu salin hasilnya kembali ke folder /apk. Pastikan server Laravel dijalankan dengan --host=0.0.0.0.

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
  - `2026_11_24_083152_create_personal_access_tokens_table.php` (Token autentikasi API Sanctum)
- **REST API Kurir & Reset Password Email**: `app/Http/Controllers/Api/KurirApiController.php` dan `routes/api.php`
- **Kode Sumber Aplikasi Mobile (Flutter)**: `mobile/`
- **Berkas APK Siap Instal**: `apk/`
- **Seeder Tambahan Demo**: `database/seeders/DemoTransitTertahanSeeder.php`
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

5. **Mekanisme Reset Password Email Lokal (O5)**:
  - Menggunakan kode OTP 6 digit yang disimpan pada tabel `password_reset_tokens` (berlaku 15 menit) dan dikirim melalui SMTP lokal ke **Mailpit**, sehingga mudah diverifikasi langsung di APK tanpa bergantung pada layanan email eksternal.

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
| **12** | Akun kurir lengkap (APK): dibuat Admin, login dengan kode kurir (KUR-01 dst.), password minimal 8 karakter, wajib ganti password saat login pertama, ganti password, lupa password direset Admin (wajib ganti saat login berikutnya), logout | **Ya** | Admin membuat kurir baru. Kurir login di APK dengan kode `KUR-XX` dan password sementara -> Diarahkan langsung ke layar ganti password sebelum dapat membuka daftar tugas. Admin dapat mereset password kurir. |
| **13** | Kurir (APK) melihat paket berstatus Dikirim yang ditugaskan kepadanya dan mengubahnya menjadi Terkirim atau Gagal Kirim dengan catatan; paket kurir lain tidak bisa dibuka atau diubah | **Ya** | Login kurir `KUR-01` di APK -> Hanya paket miliknya yang tampil. Ubah status jadi `Terkirim` atau `Gagal Kirim` (wajib isi alasan). Akses endpoint `/api/tugas-saya/{id_milik_kurir_lain}` -> Ditolak (`404`). |
| **14** | Kurir (APK) melihat paket COD berstatus Terkirim yang diantarnya dan total nilai COD yang belum disetor | **Ya** | Buka tab **COD Saya** di APK kurir -> Ditampilkan daftar paket COD `Terkirim` yang diantarkannya beserta total uang COD yang belum disetor dan sudah disetor. |

### Fitur Opsional (Nilai Tambah)

| No | Fitur Opsional | Dikerjakan (Ya/Tidak) | Langkah Uji Singkat |
|:--:|---|:---:|---|
| **O1** | Berat volumetrik panjang × lebar × tinggi (cm) ÷ 6000, dipakai bila lebih besar dari berat aktual | **Ya** | Isi dimensi P, L, T pada `/paket/create`; sistem otomatis memakai nilai terbesar antara berat aktual dan volumetrik sebagai `berat_tagih`. |
| **O2** | Asuransi opsional sebesar 0,5% dari nilai barang | **Ya** | Centang asuransi dan isi nilai barang di form paket; premi 0,5% dihitung otomatis, tampil di struk, dan masuk laporan pendapatan Manajer. |
| **O3** | Laporan performa kurir: persentase paket terkirim dan gagal | **Ya** | Buka `/manajer/laporan`; tampil rekap jumlah tugas, terkirim, gagal, serta persentase rasio keberhasilan tiap kurir. |
| **O4** | Penanda paket tertahan lebih dari 3 hari di status Transit | **Ya** | Jalankan `DemoTransitTertahanSeeder`; paket berstatus `Transit` > 3 hari muncul dengan penanda merah `Tertahan > 3 Hari` di daftar paket & dashboard Admin. |
| **O5** | Reset password lewat email menggunakan server email tiruan lokal (Mailpit) | **Ya** | Simpan email opsional kurir di tab Profil APK / form Admin, lalu klik *Lupa Password? Reset via Email* di layar login APK; kode OTP 6 digit masuk ke kotak masuk Mailpit (`http://127.0.0.1:8025`). |

---

## 9. Belum Selesai / Keterbatasan

1. **Catatan Kronologi Pengerjaan (Sebelum Kulminasi Sesi 1 dan setelah Kulminasi):**
   - **Sebelum Kulminasi Sesi 1 (23 November 2026, commit `f395086` — ditandai pada branch `sebelum-kulminasi-23-nov-2026` dan tag `v1.0-kulminasi-23-nov-2026`):** Merupakan titik akhir pengerjaan aplikasi web utama sebelum kulminasi sesi 1.
   - **Pengerjaan lanjut (24 November 2026, mulai commit `3ddc028` hingga terbaru pada branch `main`):** Melengkapi fitur opsional (O1–O5), membangun REST API Laravel Sanctum, menyiapkan Mailpit, serta membuat aplikasi mobile Android Flutter beserta berkas rilis di folder `/apk` agar seluruh spesifikasi kebutuhan klien terpenuhi. Seluruh riwayat commit dibiarkan asli sesuai waktu pengerjaan sebagai bentuk transparansi.
2. **Penyimpanan Berkas CSV**: Berkas CSV dibaca baris per baris (*stream* via `fgetcsv`) untuk disimpan ke database. Berkas unggahan hanya disimpan sementara di `storage/app/temp_impor/{session_id}` selama proses verifikasi zona manual berlangsung, dan otomatis dihapus permanen (`File::deleteDirectory`) setelah impor selesai atau dibatalkan.
3. **Alamat Server APK pada Perangkat Fisik**: Build APK bawaan di folder `/apk` dikonfigurasi menggunakan `10.0.2.2` untuk Android Emulator; untuk pengujian di HP fisik diperlukan penyesuaian IP lokal server pada `api_service.dart` dan build ulang APK.

---

## 10. Referensi dan Bantuan

### Dokumentasi Resmi Laravel
Sebagai sumber utama yang untuk pencarian cara penggunaan framework dan pencarian syntax

### Dokumentasi Resmi Tailwind CSS

Sebagai sumber utama untuk pencarian cara penggunaan dan pencarian syntax

### Dokumentasi Resmi Flutter & Dart
Sebagai sumber utama untuk pembuatan antarmuka mobile Android, navigasi layar, dan koneksi REST API menggunakan `http` serta `shared_preferences`.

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

7. Membantu membangun widget untuk pembuatan antarmuka mobile Android, manajemen state lokal, dan koneksi REST API menggunakan http serta shared_preferences.
