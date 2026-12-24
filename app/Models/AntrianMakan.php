<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntrianMakan extends Model
{
    protected $table = 'antrian_makans';

    protected $fillable = [
        'jadwal_makan_id',
        'kategori',
        'santri_id',
        'tamu_id',
        'nama',
        'qrcode',
        'nomor_rfid',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
        ];
    }

    public function jadwalMakan()
    {
        return $this->belongsTo(JadwalMakan::class);
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }
}
