<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PencucianKendaraan extends Model
{
    public const JENIS_LUAR = 'luar';

    public const JENIS_DALAM = 'dalam';

    public const JENIS_FULL = 'full';

    public const TEMPAT_INTERNAL = 'internal';

    public const TEMPAT_EKSTERNAL = 'eksternal';

    protected $table = 'bjs_pencucian_kendaraans';

    protected $fillable = [
        'tanggal',
        'kendaraan_id',
        'jenis_cuci',
        'kategori_tempat',
        'nama_tempat_cuci',
        'biaya',
        'petugas_id',
        'bukti_kwitansi',
        'foto_kegiatan',
        'keterangan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public static function jenisCuciLabels(): array
    {
        return [
            self::JENIS_LUAR => 'Cuci Luar',
            self::JENIS_DALAM => 'Cuci Dalam',
            self::JENIS_FULL => 'Full (Luar + Dalam)',
        ];
    }

    public static function kategoriTempatLabels(): array
    {
        return [
            self::TEMPAT_INTERNAL => 'Pondok / Sendiri',
            self::TEMPAT_EKSTERNAL => 'Tempat Cucian Luar',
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

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'petugas_id');
    }
}