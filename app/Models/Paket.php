<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function pengirim():BelongsTo {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function kurir():BelongsTo {
        return $this->belongsTo(Kurir::class, 'kurir_id');
    }

    public function pencatat(): BelongsTo {
        return $this->belongsTo(User::class, 'pencatat_id');
    }

    public function penyetor(): BelongsTo {
        return $this->belongsTo(User::class, 'penyetor_id');
    }

    public function riwayat(): HasOne {
        return $this->hasOne(PaketRiwayat::class, 'riwayat_id');
    }

}
