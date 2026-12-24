<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    public const JENIS_MOBIL = 'mobil';

    public const JENIS_MOTOR = 'motor';

    public const JENIS_BUS = 'bus';

    public const JENIS_TRUK = 'truk';

    protected $table = 'bjs_kendaraans';

    protected $fillable = [
        'no_plat',
        'merk',
        'jenis_kendaraan',
        'tahun',
        'warna',
        'km_terakhir',
        'aktif',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'km_terakhir' => 'decimal:1',
            'aktif' => 'boolean',
        ];
    }

    public static function jenisLabels(): array
    {
        return [
            self::JENIS_MOBIL => 'Mobil',
            self::JENIS_MOTOR => 'Sepeda Motor',
            self::JENIS_BUS => 'Bus',
            self::JENIS_TRUK => 'Truk',
        ];
    }
}