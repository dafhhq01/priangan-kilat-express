<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kurir;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Tarif Zona Awal
        TarifZona::updateOrCreate(['zona' => 1], ['harga_per_kg' => 8000]);
        TarifZona::updateOrCreate(['zona' => 2], ['harga_per_kg' => 12000]);
        TarifZona::updateOrCreate(['zona' => 3], ['harga_per_kg' => 20000]);

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin Loket',
                'password' => Hash::make('password'),
                'peran' => 'admin',
                'wajib_ganti_password' => false,
            ]
        );

        // Manajer
        User::updateOrCreate(
            ['email' => 'manajer@gmail.com'],
            [
                'nama' => 'Manajer Operasional',
                'password' => Hash::make('password'),
                'peran' => 'manajer',
                'wajib_ganti_password' => false,
            ]
        );
    }
}
