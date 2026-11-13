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
        Schema::create('tarif_zonas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengubah_id')->nullable()->constrained('users');
            $table->integer('zona');
            $table->integer('harga_per_kg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_zonas');
    }
};
