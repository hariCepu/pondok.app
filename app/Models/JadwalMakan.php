<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalMakan extends Model
{
    protected $table = 'jadwal_makans';

    protected $fillable = [
        'nama',
        'jam_mulai',
        'jam_selesai',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'jam_mulai' => 'datetime:H:i',
            'jam_selesai' => 'datetime:H:i',
            'is_active' => 'boolean',
        ];
    }

    public function antrianMakans()
    {
        return $this->hasMany(AntrianMakan::class);
    }
}
