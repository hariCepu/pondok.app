<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpTransferObat extends Model
{
    protected $table = 'ukp_transfer_obats';

    protected $fillable = [
        'obat_id',
        'dari_unit_id',
        'ke_unit_id',
        'jumlah',
        'tanggal',
        'status',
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

    public function dariUnit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'dari_unit_id');
    }

    public function keUnit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'ke_unit_id');
    }
}
