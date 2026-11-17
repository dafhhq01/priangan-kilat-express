<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kurir extends Model
{
    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'telepon',
        'aktif',
        'batas_paket'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pakets(): HasMany {
        return $this->hasMany(Paket::class, 'kurir_id');
    }
}
