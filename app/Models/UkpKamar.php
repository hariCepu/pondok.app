<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpKamar extends Model
{
    protected $table = 'ukp_kamars';

    protected $fillable = [
        'unit_ukp_id',
        'nama_kamar',
        'nama_bangunan',
        'keterangan',
        'aktif',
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

    public function beds(): HasMany
    {
        return $this->hasMany(UkpBed::class, 'kamar_id');
    }
}
