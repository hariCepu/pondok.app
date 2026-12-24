<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosisiGuru extends Model
{
    protected $table = 'posisi_gurus';

    public const KODE_PETUGAS_KESEHATAN = 'petugas_kesehatan';

    public const KODE_KOORDINATOR_KEBERSIHAN = 'koordinator_kebersihan';

    public const KODE_KOORDINATOR_TAMU_VIP = 'koordinator_tamu_vip';

    public const KODE_KOORDINATOR_BENGKEL = 'koordinator_bengkel';

    public const KODE_KOORDINATOR_SOPIR = 'koordinator_sopir';

    public const KODE_SOPIR = 'sopir';

    public const KODE_MEKANIK = 'mekanik';

    public const KODE_KOORDINATOR_PERTAMANAN = 'koordinator_pertamanan';

    public const KODE_PERTAMANAN = 'pertamanan';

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
     * Pilihan [id => nama] untuk checkbox posisi guru.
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