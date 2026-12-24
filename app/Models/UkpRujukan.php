<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpRujukan extends Model
{
    protected $table = 'ukp_rujukans';

    protected $fillable = [
        'pasien_kesehatan_id',
        'unit_ukp_id',
        'tanggal',
        'jam',
        'nama_rumah_sakit',
        'alasan',
        'diagnosis',
        'petugas_id',
        'pendamping_id',
        'kendaraan',
        'catatan',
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

    public function pendamping(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'pendamping_id');
    }

    public static function statusLabels(): array
    {
        return [
            'persiapan' => 'Persiapan',
            'dirujuk' => 'Dirujuk',
            'ditangani_rs' => 'Sedang Ditangani RS',
            'selesai' => 'Selesai',
            'kembali' => 'Kembali ke Pondok',
        ];
    }
}
