<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosisiPengurus extends Model
{
    protected $table = 'posisi_pengurus';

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
     * Pilihan [id => nama] untuk checkbox posisi pengurus.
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