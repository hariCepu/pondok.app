<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlasifikasiSantri extends Model
{
    protected $table = 'klasifikasi_santris';

    public const KODE_KELAS_LAMBATAN = 'kelas_lambatan';

    public const KODE_KELAS_CEPATAN = 'kelas_cepatan';

    public const KODE_SARINGAN = 'saringan';

    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Pilihan [id => nama] untuk dropdown klasifikasi santri.
     */
    public static function options(): array
    {
        return static::query()
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('nama')
            ->pluck('nama', 'id')
            ->all();
    }
}