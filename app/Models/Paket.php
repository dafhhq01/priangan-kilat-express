<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = [
        'no_resi',
        'tanggal_masuk',
        'penerima_nama',
        'penerima_telepon',
        'penerima_alamat',
        'kota_tujuan',
        'zona',
        'zona_manual',
        'berat_kg',
        'berat_tagih',
        'perlu_verifikasi',
        'layanan',
        'tarif_per_kg',
        'ongkir',
        'nilai_cod',
        'biaya_cod',
        'status',
        'jumlah_gagal'
    ];
}
