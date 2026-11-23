<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Paket extends Model
{

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'zona_manual' => 'boolean',
            'perlu_verifikasi' => 'boolean',
            'berat_kg' => 'decimal:2',
            'panjang_cm' => 'decimal:2',
            'lebar_cm' => 'decimal:2',
            'tinggi_cm' => 'decimal:2',
            'berat_volumetrik' => 'decimal:2',
            'disetor_at' => 'datetime', 
        ];
    }

    protected $fillable = [
        'pelanggan_id',
        'kurir_id',
        'pencatat_id',
        'penyetor_id',
        'disetor_at',
        'no_resi',
        'tanggal_masuk',
        'penerima_nama',
        'penerima_telepon',
        'penerima_alamat',
        'kota_tujuan',
        'zona',
        'zona_manual',
        'berat_kg',
        'panjang_cm',
        'lebar_cm',
        'tinggi_cm',
        'berat_volumetrik',
        'berat_tagih',
        'perlu_verifikasi',
        'layanan',
        'tarif_per_kg',
        'ongkir',
        'nilai_barang',
        'biaya_asuransi',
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

    public function riwayat(): HasMany {
        return $this->hasMany(PaketRiwayat::class, 'paket_id')->orderBy('created_at');
    }

    public function totalBayarLoket(): int
    {
        return (int) $this->ongkir + (int) $this->biaya_cod + (int) $this->biaya_asuransi;
    }

    public function teleponSamar(): string
    {
        return \App\Services\Telepon::samarkan($this->penerima_telepon);
    }

    // Cek paket ketahan 3 hari lebih di status transit
    public function tertahanTransit(): bool
    {
        if ($this->status !== 'Transit') {
            return false;
        }

        // Ambil waktu terakhir masuk transit dari riwayat, kalo ga ada pake updated_at
        $waktuTransit = $this->relationLoaded('riwayat')
            ? ($this->riwayat->where('status', 'Transit')->last()?->created_at ?? $this->updated_at)
            : $this->updated_at;

        return $waktuTransit !== null && $waktuTransit->lte(now()->subDays(3));
    }

}
