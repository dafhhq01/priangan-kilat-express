<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'telepon',
        'aktif',
        'batas_paket'
    ];
}
