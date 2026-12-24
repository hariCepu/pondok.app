<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class KegiatanSopir extends Model
{
    public const JENIS_ANTAR_JEMPUT = 'antar_jemput';

    public const JENIS_PENGIRIMAN = 'pengiriman';

    public const JENIS_DINAS = 'perjalanan_dinas';

    public const JENIS_LAINNYA = 'lainnya';

    protected $table = 'bjs_kegiatan_sopirs';

    protected $fillable = [
        'tanggal',
        'kendaraan_id',
        'jenis_kegiatan',
        'tujuan',
        'penumpang',
        'sopir_id',
        'jam_berangkat',
        'jam_pulang',
        'jarak_tempuh',
        'keterangan',
        'foto_kegiatan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam_berangkat' => 'datetime',
            'jam_pulang' => 'datetime',
            'jarak_tempuh' => 'decimal:1',
        ];
    }

    public static function jenisKegiatanLabels(): array
    {
        return [
            self::JENIS_ANTAR_JEMPUT => 'Antar Jemput',
            self::JENIS_PENGIRIMAN => 'Pengiriman',
            self::JENIS_DINAS => 'Perjalanan Dinas',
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

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function sopir(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'sopir_id');
    }
}