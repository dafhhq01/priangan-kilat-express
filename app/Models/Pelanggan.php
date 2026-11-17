<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'telepon',
        'alamat',
        'kota'
    ];

    public function Paket():HasMany {
        return $this->hasMany(Paket::class);
    }
}
