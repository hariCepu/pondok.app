<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpObat extends Model
{
    protected $table = 'ukp_obats';

    protected $fillable = [
        'kode',
        'nama',
        'unit_ukp_id',
        'kategori',
        'satuan',
        'stok',
        'stok_minimum',
        'batch',
        'tanggal_kadaluarsa',
        'aktif',
        'keterangan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(UkpStockMovement::class, 'obat_id');
    }

    public function obatMasuks(): HasMany
    {
        return $this->hasMany(UkpObatMasuk::class, 'obat_id');
    }

    public function getMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function getKadaluarsaAttribute(): bool
    {
        return $this->tanggal_kadaluarsa
            && $this->tanggal_kadaluarsa->isPast()
            && $this->tanggal_kadaluarsa->diffInDays(now()) <= 90;
    }
}
