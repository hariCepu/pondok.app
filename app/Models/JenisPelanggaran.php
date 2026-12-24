<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggarans';

    protected $fillable = [
        'nama',
        'kategori',
        'tingkat',
        'poin',
        'keterangan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function pelanggarans()
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function aturanKafarahs()
    {
        return $this->hasMany(AturanKafarah::class);
    }
}
