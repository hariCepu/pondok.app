<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PemakaianKendaraan extends Model
{
    public const STATUS_BERJALAN = 'berjalan';

    public const STATUS_SELESAI = 'selesai';

    protected $table = 'bjs_pemakaian_kendaraans';

    protected $fillable = [
        'tanggal',
        'kendaraan_id',
        'peminjam_id',
        'keperluan',
        'tujuan',
        'sopir_id',
        'km_awal',
        'km_akhir',
        'jam_berangkat',
        'jam_kembali',
        'status',
        'keterangan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'km_awal' => 'decimal:1',
            'km_akhir' => 'decimal:1',
            'jam_berangkat' => 'datetime',
            'jam_kembali' => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_BERJALAN => 'Sedang Digunakan',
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

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'peminjam_id');
    }

    public function sopir(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'sopir_id');
    }
}