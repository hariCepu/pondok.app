<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpPasienEvent extends Model
{
    protected $table = 'ukp_pasien_events';

    protected $fillable = [
        'event_kesehatan_id',
        'pasien_type',
        'santri_id',
        'guru_id',
        'tamu_id',
        'nama_peserta_luar',
        'jenis_kelamin',
        'waktu_kejadian',
        'lokasi',
        'keluhan',
        'pemeriksaan',
        'tindakan',
        'obat',
        'petugas_id',
        'status_akhir',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kejadian' => 'datetime',
        ];
    }

    public function eventKesehatan(): BelongsTo
    {
        return $this->belongsTo(UkpEventKesehatan::class, 'event_kesehatan_id');
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function tamu(): BelongsTo
    {
        return $this->belongsTo(Tamu::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'petugas_id');
    }

    public function getNamaPesertaAttribute(): ?string
    {
        if ($this->nama_peserta_luar) {
            return $this->nama_peserta_luar;
        }

        return match ($this->pasien_type) {
            'santri' => $this->santri?->nama,
            'guru' => $this->guru?->nama,
            'tamu' => $this->tamu?->nama_tamu,
            default => null,
        };
    }

    public static function pasienTypeLabels(): array
    {
        return UkpJenisPasien::options();
    }

    public static function statusAkhirLabels(): array
    {
        return [
            'selesai_lokasi' => 'Selesai di Lokasi',
            'dibawa_ukp' => 'Dibawa ke UKP',
            'dirujuk_rs' => 'Dirujuk RS',
        ];
    }
}
