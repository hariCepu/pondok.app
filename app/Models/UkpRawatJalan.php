<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpRawatJalan extends Model
{
    protected $table = 'ukp_rawat_jalans';

    protected $fillable = [
        'pemeriksaan_id',
        'pasien_kesehatan_id',
        'unit_ukp_id',
        'tindakan',
        'jadwal_kontrol',
        'catatan',
        'status',
        'petugas_id',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_kontrol' => 'date',
        ];
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(UkpPemeriksaan::class, 'pemeriksaan_id');
    }

    public function pasienKesehatan(): BelongsTo
    {
        return $this->belongsTo(UkpPasienKesehatan::class, 'pasien_kesehatan_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'petugas_id');
    }
}
