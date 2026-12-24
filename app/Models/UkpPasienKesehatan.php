<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpPasienKesehatan extends Model
{
    protected $table = 'ukp_pasien_kesehatans';

    protected $fillable = [
        'unit_ukp_id',
        'pasien_type',
        'santri_id',
        'guru_id',
        'tamu_id',
        'nama_lengkap',
        'jenis_kelamin',
        'status',
        'catatan',
        'created_by',
        'updated_by',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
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

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(UkpPemeriksaan::class, 'pasien_kesehatan_id');
    }

    public function rawatJalans(): HasMany
    {
        return $this->hasMany(UkpRawatJalan::class, 'pasien_kesehatan_id');
    }

    public function rawatInaps(): HasMany
    {
        return $this->hasMany(UkpRawatInap::class, 'pasien_kesehatan_id');
    }

    public function rujukans(): HasMany
    {
        return $this->hasMany(UkpRujukan::class, 'pasien_kesehatan_id');
    }

    /**
     * Nama pasien yang terbaca (dari sumber master / snapshot).
     */
    public function getNamaDisplayAttribute(): ?string
    {
        if ($this->nama_lengkap) {
            return $this->nama_lengkap;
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
}
