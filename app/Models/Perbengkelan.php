<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Perbengkelan extends Model
{
    public const KATEGORI_INTERNAL = 'internal';

    public const KATEGORI_EKSTERNAL = 'eksternal';

    public const STATUS_ANTRIAN = 'antrian';

    public const STATUS_PROSES = 'proses';

    public const STATUS_SELESAI = 'selesai';

    protected $table = 'bjs_perbengkelans';

    protected $fillable = [
        'tanggal',
        'kendaraan_id',
        'jenis_perbaikan_id',
        'kategori_bengkel',
        'nama_bengkel',
        'uraian',
        'biaya',
        'status',
        'penanggung_jawab_id',
        'bukti_foto',
        'foto_kegiatan',
        'catatan',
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

    public static function kategoriLabels(): array
    {
        return [
            self::KATEGORI_INTERNAL => 'Bengkel Sendiri',
            self::KATEGORI_EKSTERNAL => 'Bengkel Luar',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_ANTRIAN => 'Antrian',
            self::STATUS_PROSES => 'Dikerjakan',
            self::STATUS_SELESAI => 'Selesai',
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

    public function jenisPerbaikan(): BelongsTo
    {
        return $this->belongsTo(JenisPerbaikan::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'penanggung_jawab_id');
    }
}