<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiKegiatan extends Model
{
    protected $table = 'presensi_kegiatans';

    protected $fillable = [
        'jadwal_kegiatan_id',
        'kegiatan_id',
        'santri_id',
        'tanggal',
        'jam_presensi',
        'status',
        'metode',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function jadwalKegiatan()
    {
        return $this->belongsTo(JadwalKegiatan::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'tidak_hadir' => 'Tidak Hadir',
            default => $this->status,
        };
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode) {
            'rfid' => 'RFID',
            'qrcode' => 'QR Code',
            'manual' => 'Manual',
            default => $this->metode,
        };
    }
}
