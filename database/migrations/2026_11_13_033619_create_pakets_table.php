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
            $table->string('no_resi');
            $table->date('tanggal_masuk');
            $table->string('penerima_nama');
            $table->string('penerima_telepon');
            $table->string('penerima_alamat');
            $table->string('kota_tujuan');
            $table->integer('zona');
            $table->boolean('zona_manual');
            $table->decimal('berat_kg')->nullable();
            $table->integer('berat_tagih')->nullable();
            $table->boolean('perlu_verifikasi');
            $table->enum('layanan', ['reguler', 'express']);
            $table->integer('tarif_per_kg');
            $table->integer('ongkir');
            $table->integer('nilai_cod');
            $table->integer('biaya_cod');
            $table->enum('status', ['Diterima', 'Transit','Dikirim', 'Terkirim', 'Gagal kirim', 'Retur']);
            $table->integer('jumlah_gagal');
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
