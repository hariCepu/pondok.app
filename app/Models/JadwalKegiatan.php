<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    protected $table = 'jadwal_kegiatans';

    protected $fillable = [
        'kegiatan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'guru_id',
        'kamar_santri_id',
        'lokasi',
        'toleransi_menit',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'jam_mulai' => 'datetime:H:i',
            'jam_selesai' => 'datetime:H:i',
            'aktif' => 'boolean',
        ];
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kamarSantri()
    {
        return $this->belongsTo(KamarSantri::class);
    }

    public function pembinaPendamping()
    {
        return $this->belongsToMany(
            Guru::class,
            'guru_pendamping_jadwal',
            'jadwal_kegiatan_id',
            'guru_id'
        );
    }

    public function presensiKegiatans()
    {
        return $this->hasMany(PresensiKegiatan::class);
    }

    public function getHariLabelAttribute(): string
    {
        return match (strtolower($this->hari)) {
            'minggu' => 'Minggu',
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            default => $this->hari,
        };
    }
}
