<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpMonitoringInap extends Model
{
    protected $table = 'ukp_monitoring_inaps';

    protected $fillable = [
        'rawat_inap_id',
        'tanggal',
        'jam',
        'petugas_id',
        'suhu',
        'tekanan_darah',
        'denyut_nadi',
        'saturasi_oksigen',
        'kondisi',
        'tindakan',
        'obat',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function rawatInap(): BelongsTo
    {
        return $this->belongsTo(UkpRawatInap::class, 'rawat_inap_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'petugas_id');
    }
}
