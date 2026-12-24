<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpObatMasuk extends Model
{
    protected $table = 'ukp_obat_masuks';

    protected $fillable = [
        'obat_id',
        'unit_ukp_id',
        'jumlah',
        'tanggal',
        'sumber',
        'no_faktur',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(UkpObat::class, 'obat_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
    }
}
