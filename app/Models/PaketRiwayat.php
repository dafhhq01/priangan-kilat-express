<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRiwayat extends Model
{
    protected $fillable = [
        'status_dari',
        'status',
        'pelaku_peran',
        'catatan'
    ];
}
