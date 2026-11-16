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

        // Contoh 1 Pelanggan Pengirim untuk uji coba form input paket
        Pelanggan::updateOrCreate(
            ['telepon' => '081234567801'],
            [
                'nama' => 'Toko Baju Soreang',
                'alamat' => 'Jl. Raya Soreang No. 12, Kab. Bandung',
            ]
        );

        User::create([
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'peran' => 'admin',
            'wajib_ganti_password' => false
        ]);

        // Manajer 
        User::create([
            'nama' => 'Manajer',
            'email' => 'manajer@gmail.com',
            'password' => Hash::make('password'),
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
            'nama' => 'Admin Baru',
            'email' => 'baru@gmail.com',
            'password' => Hash::make('password'),
            'peran' => 'admin',
            'wajib_ganti_password' => true,
        ]);
    }
}
