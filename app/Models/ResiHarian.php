<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResiHarian extends Model
{
    protected $fillable = [
        'tanggal',
        'nomor_terakhir'
    ];
}
