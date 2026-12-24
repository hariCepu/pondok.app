<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerbaikan extends Model
{
    protected $table = 'bjs_jenis_perbaikans';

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
     * Pilihan [id => nama] untuk dropdown jenis perbaikan.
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