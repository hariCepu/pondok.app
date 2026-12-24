<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UkpPemeriksaan extends Model
{
    protected $table = 'ukp_pemeriksaans';

    protected $fillable = [
        'pasien_kesehatan_id',
        'unit_ukp_id',
        'tanggal',
        'jam',
        'petugas_id',
        'keluhan',
        'suhu',
        'tekanan_darah',
        'denyut_nadi',
        'saturasi_oksigen',
        'berat_badan',
        'tinggi_badan',
        'diagnosis',
        'tindakan',
        'catatan',
        'keputusan',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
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

    public function rawatJalan(): HasOne
    {
        return $this->hasOne(UkpRawatJalan::class, 'pemeriksaan_id');
    }

    public static function keputusanLabels(): array
    {
        return [
            'rawat_jalan' => 'Rawat Jalan',
            'rawat_inap' => 'Rawat Inap',
            'rujuk' => 'Rujuk Rumah Sakit',
            'selesai' => 'Selesai',
        ];
    }
}
