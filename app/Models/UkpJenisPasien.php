<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UkpJenisPasien extends Model
{
    protected $table = 'ukp_jenis_pasiens';

    public const KODE_SANTRI = 'santri';

    public const KODE_GURU = 'guru';

    public const KODE_TAMU = 'tamu';

    public const KODE_PESERTA_LUAR = 'peserta_luar';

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
     * Kode jenis pasien yang bersumber dari data master (santri/guru/tamu).
     */
    public static function kodeSumberMaster(): array
    {
        return [static::KODE_SANTRI, static::KODE_GURU, static::KODE_TAMU];
    }

    /**
     * Pilihan [kode => nama] untuk dropdown Jenis Pasien.
     */
    public static function options(bool $hanyaAktif = true): array
    {
        return static::query()
            ->when($hanyaAktif, fn ($q) => $q->where('aktif', true))
            ->orderBy('urutan')
            ->orderBy('nama')
            ->pluck('nama', 'kode')
            ->all();
    }
}