<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $table = 'santris';

    protected $fillable = [
        'pondok',
        'nis',
        'nama',
        'jenis_kelamin',

        'status_id',
        'pelajar_id',
        'klasifikasi_santri_id',
        'tipe_boarding',
        'kamar_santri_id',

        'tanggal_lahir',
        'umur',

        'asal',
        'wali',
        'nomor_hp',

        'foto',

        'rfid',
        'rfid_status',

        'qrcode',
        'qrcode_status',

        'aktif',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($santri) {

            // auto QR jika kosong
            if (! $santri->qrcode) {
                $santri->qrcode = 'SNTR-'.time().rand(1000, 9999);
            }
        });
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function pelajar()
    {
        return $this->belongsTo(Pelajar::class);
    }

    public function klasifikasiSantri()
    {
        return $this->belongsTo(KlasifikasiSantri::class);
    }

    public function kamarSantri()
    {
        return $this->belongsTo(KamarSantri::class);
    }

    public function presensiKegiatans()
    {
        return $this->hasMany(PresensiKegiatan::class);
    }

    public function pelanggarans()
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function pembinaans()
    {
        return $this->hasMany(Pembinaan::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_santri')
            ->withPivot(['hubungan', 'is_primary'])
            ->withTimestamps();
    }

    public function izins()
    {
        return $this->hasMany(Izin::class);
    }

    public function notifikasiWalis()
    {
        return $this->hasMany(NotifikasiWali::class);
    }

    public function progressPengajians()
    {
        return $this->hasMany(ProgressPengajian::class);
    }

    public function pasienKesehatans()
    {
        return $this->hasMany(UkpPasienKesehatan::class);
    }

    /**
     * Label terbaca untuk tipe boarding santri.
     */
    public function getTipeBoardingLabelAttribute(): ?string
    {
        return self::tipeBoardingLabels()[$this->tipe_boarding] ?? $this->tipe_boarding;
    }

    public static function tipeBoardingLabels(): array
    {
        return [
            'sekolah' => 'Boarding + Sekolah',
            'kuliah' => 'Boarding + Kuliah',
            'reguler' => 'Boarding Reguler',
            'person' => 'Person (Bayar Mandiri)',
        ];
    }
}
