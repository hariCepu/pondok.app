<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';

    protected $fillable = [
        'kategori_kegiatan_id',
        'nama',
        'jenis',
        'lokasi',
        'wajib',
        'aktif',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function kategoriKegiatan()
    {
        return $this->belongsTo(KategoriKegiatan::class);
    }

    public function jadwalKegiatans()
    {
        return $this->hasMany(JadwalKegiatan::class);
    }

    public function presensiKegiatans()
    {
        return $this->hasMany(PresensiKegiatan::class);
    }
}
