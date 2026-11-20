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
