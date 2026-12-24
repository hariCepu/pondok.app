<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan extends Model
{
    protected $table = 'pembinaans';

    protected $fillable = [
        'santri_id',
        'pelanggaran_id',
        'aturan_kafarah_id',
        'tanggal',
        'pembina_id',
        'status',
        'verifikasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'verifikasi' => 'boolean',
        ];
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function pelanggaran()
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    public function aturanKafarah()
    {
        return $this->belongsTo(AturanKafarah::class);
    }

    public function pembina()
    {
        return $this->belongsTo(Guru::class, 'pembina_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'belum_dilaksanakan' => 'Belum Dilaksanakan',
            'proses' => 'Proses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }
}
