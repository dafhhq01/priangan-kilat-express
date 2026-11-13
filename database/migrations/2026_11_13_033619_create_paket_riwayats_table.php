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
            $table->enum('status_dari', ['Diterima', 'Transit','Dikirim', 'Terkirim', 'Gagal kirim', 'Retur'])->nullable();
            $table->enum('status', ['Diterima', 'Transit','Dikirim', 'Terkirim', 'Gagal kirim', 'Retur']);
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
