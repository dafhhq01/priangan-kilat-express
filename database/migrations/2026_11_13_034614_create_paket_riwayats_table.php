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
        Schema::create('paket_riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('pakets');
            $table->foreignId('pelaku_id')->nullable()->constrained('users');
            $table->foreignId('kurir_tujuan_id')->nullable()->constrained('kurirs');
            $table->enum('status_dari', ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'])->nullable();
            $table->enum('status', ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur']);
            $table->string('pelaku_peran');
            $table->string('catatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_riwayats');
    }
};
