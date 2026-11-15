<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kurir;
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
        User::create([
            'nama' => 'Admin 1',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'peran' => 'admin',
            'wajib_ganti_password' => false
        ]);

        // Manajer 
        User::create([
            'nama' => 'Siti Manajer',
            'email' => 'manajer@priangan.id',
            'password' => Hash::make('password123'),
            'peran' => 'manajer',
            'wajib_ganti_password' => false,
        ]);

        // Kurir Aktif 
        $userKurirAktif = User::create([
            'nama' => 'Kurir',
            'email' => null, 
            'password' => Hash::make('password'),
            'peran' => 'kurir',
            'wajib_ganti_password' => false,
        ]);

        Kurir::create([
            'user_id' => $userKurirAktif->id,
            'kode' => 'KUR-001',
            'nama' => 'Kurir',
            'telepon' => '081234567890',
            'aktif' => true,
            'batas_paket' => 20,
        ]);

        // Kurir Nonaktif
        $userKurirNonaktif = User::create([
            'nama' => 'Kurir Nonaktif',
            'email' => null,
            'password' => Hash::make('password'),
            'peran' => 'kurir',
            'wajib_ganti_password' => false,
        ]);

        Kurir::create([
            'user_id' => $userKurirNonaktif->id,
            'kode' => 'KUR-002',
            'nama' => 'Kurir Nonaktif',
            'telepon' => '081299998888',
            'aktif' => false,
            'batas_paket' => 20,
        ]);

        // Admin baru, wajib ganti password
        User::create([
            'nama' => 'Rina Admin Baru',
            'email' => 'baru@gmail.com',
            'password' => Hash::make('password'),
            'peran' => 'admin',
            'wajib_ganti_password' => true,
        ]);
    }
}
