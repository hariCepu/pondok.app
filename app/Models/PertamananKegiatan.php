<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PertamananKegiatan extends Model
{
    public const JENIS_PENANAMAN = 'penanaman';

    public const JENIS_PERAWATAN = 'perawatan';

    public const JENIS_PEMUPUKAN = 'pemupukan';

    public const JENIS_PENYIRAMAN = 'penyiraman';

    public const JENIS_PANEN = 'panen';

    public const JENIS_LAINNYA = 'lainnya';

    protected $table = 'pertamanan_kegiatans';

    protected $fillable = [
        'tanggal',
        'lokasi_id',
        'jenis_kegiatan',
        'nama_tanaman',
        'petugas',
        'jam_mulai',
        'jam_selesai',
        'uraian',
        'dokumentasi',
        'keterangan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam_mulai' => 'datetime',
            'jam_selesai' => 'datetime',
        ];
    }

    public static function jenisKegiatanLabels(): array
    {
        return [
            self::JENIS_PENANAMAN => 'Penanaman',
            self::JENIS_PERAWATAN => 'Perawatan',
            self::JENIS_PEMUPUKAN => 'Pemupukan',
            self::JENIS_PENYIRAMAN => 'Penyiraman',
            self::JENIS_PANEN => 'Panen',
            self::JENIS_LAINNYA => 'Lainnya',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->created_by) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(function (self $model) {
            $model->updated_by = Auth::id();
        });
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(PertamananLokasi::class, 'lokasi_id');
    }
}
