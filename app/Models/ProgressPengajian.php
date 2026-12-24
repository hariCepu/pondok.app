<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressPengajian extends Model
{
    protected $table = 'progress_pengajians';

    protected $fillable = [
        'santri_id',
        'bidang_pengajian_id',
        'posisi',
        'keterangan',
        'persentase',
        'tanggal_update',
    ];

    protected function casts(): array
    {
        return [
            'persentase' => 'integer',
            'tanggal_update' => 'date',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function bidangPengajian(): BelongsTo
    {
        return $this->belongsTo(BidangPengajian::class);
    }
}
