<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpBed extends Model
{
    protected $table = 'ukp_beds';

    protected $fillable = [
        'kamar_id',
        'nama_bed',
        'status',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(UkpKamar::class, 'kamar_id');
    }

    public function rawatInaps(): HasMany
    {
        return $this->hasMany(UkpRawatInap::class);
    }

    public static function statusLabels(): array
    {
        return [
            'kosong' => 'Kosong',
            'terisi' => 'Terisi',
            'maintenance' => 'Maintenance',
        ];
    }
}
