<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifZona extends Model
{
    protected $fillable = [
        'zona',
        'harga_per_kg'
    ];

    public function pengubah(): BelongsTo {
        return $this->belongsTo(User::class, 'pengubah_id');
    }
}
