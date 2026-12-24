<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guru extends Model
{
    protected $table = 'gurus';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'jabatan',
        'telepon',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    /**
     * Posisi / koordinator yang diampu (Petugas Kesehatan, Koordinator Kebersihan, dll).
     */
    public function posisis(): BelongsToMany
    {
        return $this->belongsToMany(PosisiGuru::class, 'guru_posisi', 'guru_id', 'posisi_guru_id');
    }

    /**
     * Posisi sebagai pengurus (Pengurus Harian, Bendahara, dll).
     */
    public function posisiPenguruses(): BelongsToMany
    {
        return $this->belongsToMany(PosisiPengurus::class, 'pengurus_posisi', 'guru_id', 'posisi_pengurus_id');
    }

    /**
     * Filter: hanya guru berposisi Petugas Kesehatan.
     */
    public function scopePetugasKesehatan(Builder $query): Builder
    {
        return $query->whereHas('posisis', fn ($q) => $q->where('kode', PosisiGuru::KODE_PETUGAS_KESEHATAN));
    }

    /**
     * Apakah guru ini berposisi Petugas Kesehatan.
     */
    public function isPetugasKesehatan(): bool
    {
        return $this->relationLoaded('posisis')
            ? $this->posisis->contains('kode', PosisiGuru::KODE_PETUGAS_KESEHATAN)
            : $this->posisis()->where('kode', PosisiGuru::KODE_PETUGAS_KESEHATAN)->exists();
    }

    /**
     * Filter: guru yang memiliki salah satu posisi pada kode tertentu
     * (cth: 'koordinator_bengkel', 'sopir', 'mekanik').
     */
    public function scopeMemilikiPosisi(Builder $query, string|array $kodes): Builder
    {
        return $query->whereHas('posisis', fn ($q) => $q->whereIn('kode', (array) $kodes));
    }

    public function jadwalKegiatans()
    {
        return $this->hasMany(JadwalKegiatan::class);
    }

    public function jadwalPendamping()
    {
        return $this->belongsToMany(
            JadwalKegiatan::class,
            'guru_pendamping_jadwal',
            'guru_id',
            'jadwal_kegiatan_id'
        );
    }

    public function pembinaans()
    {
        return $this->hasMany(Pembinaan::class, 'pembina_id');
    }

    public function pasienKesehatans()
    {
        return $this->hasMany(UkpPasienKesehatan::class);
    }
}
