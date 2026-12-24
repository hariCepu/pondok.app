<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class PertamananLokasi extends Model
{
    public const JENIS_GREEN_HOUSE = 'green_house';

    public const JENIS_LAHAN_TERBUKA = 'lahan_terbuka';

    public const JENIS_KEBUN = 'kebun';

    protected $table = 'pertamanan_lokasis';

    protected $fillable = [
        'nama',
        'jenis_lokasi',
        'luas',
        'lokasi_detail',
        'aktif',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public static function jenisLokasiLabels(): array
    {
        return [
            self::JENIS_GREEN_HOUSE => 'Green House',
            self::JENIS_LAHAN_TERBUKA => 'Lahan Terbuka',
            self::JENIS_KEBUN => 'Kebun',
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

    public function kegiatans(): HasMany
    {
        return $this->hasMany(PertamananKegiatan::class, 'lokasi_id');
    }

    public function hasils(): HasMany
    {
        return $this->hasMany(PertamananHasil::class, 'lokasi_id');
    }
}
