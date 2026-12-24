<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpRawatInap extends Model
{
    protected $table = 'ukp_rawat_inaps';

    protected $fillable = [
        'pasien_kesehatan_id',
        'unit_ukp_id',
        'bed_id',
        'tanggal_masuk',
        'jam_masuk',
        'tanggal_keluar',
        'diagnosis',
        'status',
        'petugas_id',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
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

    public function bed(): BelongsTo
    {
        return $this->belongsTo(UkpBed::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'petugas_id');
    }

    public function monitorings(): HasMany
    {
        return $this->hasMany(UkpMonitoringInap::class, 'rawat_inap_id');
    }

    public static function statusLabels(): array
    {
        return [
            'dirawat' => 'Dirawat',
            'observasi' => 'Observasi',
            'menunggu_rujukan' => 'Menunggu Rujukan',
            'pulang' => 'Pulang',
            'dirujuk' => 'Dirujuk',
        ];
    }
}
