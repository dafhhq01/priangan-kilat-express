<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggans');
            $table->foreignId('kurir_id')->nullable()->constrained('kurirs');
            $table->foreignId('pencatat_id')->nullable()->constrained('users');
            $table->foreignId('penyetor_id')->nullable()->constrained('users');
            $table->timestamp('disetor_at')->nullable();
            $table->string('no_resi')->unique();
            $table->date('tanggal_masuk');
            $table->string('penerima_nama');
            $table->string('penerima_telepon');
            $table->string('penerima_alamat')->nullable();
            $table->string('kota_tujuan');
            $table->integer('zona');
            $table->boolean('zona_manual')->default(false);
            $table->decimal('berat_kg')->nullable();
            $table->decimal('panjang_cm', 8, 2)->nullable();
            $table->decimal('lebar_cm', 8, 2)->nullable();
            $table->decimal('tinggi_cm', 8, 2)->nullable();
            $table->decimal('berat_volumetrik', 8, 2)->nullable();
            $table->integer('berat_tagih')->nullable();
            $table->boolean('perlu_verifikasi')->default(0);
            $table->enum('layanan', ['reguler', 'express']);
            $table->integer('tarif_per_kg');
            $table->integer('ongkir')->default(0);
            $table->integer('nilai_barang')->default(0);
            $table->integer('biaya_asuransi')->default(0);
            $table->integer('nilai_cod')->default(0);
            $table->integer('biaya_cod')->default(0);
            $table->enum('status', ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'])->default('Diterima');
            $table->integer('jumlah_gagal')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
