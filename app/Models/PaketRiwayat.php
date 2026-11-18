<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaketRiwayat extends Model
{
    protected $fillable = [
        'paket_id',
        'pelaku_id',
        'kurir_tujuan_id',
        'status_dari',
        'status',
        'pelaku_peran',
        'catatan'
    ];

    public function paket(): BelongsTo {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function pelaku():BelongsTo {
        return $this->belongsTo(User::class, 'pelaku_id');
    }

    public function kurirTujuan(): BelongsTo {
        return $this->belongsTo(Kurir::class, 'kurir_tujuan_id');
    }
}
