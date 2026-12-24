<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KamarTransaksi extends Model
{
    protected $table = 'kamar_transaksis';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_CHECKOUT = 'checkout';

    protected $fillable = [
        'kamar_id',
        'nama_kamar',
        'jenis_tamu',
        'tamu_id',
        'tamu_rombongan_id',
        'nama_tamu',
        'kategori_tamu_id',
        'tipe_kamar_id',
        'tanggal_checkin',
        'tanggal_rencana_checkout',
        'tanggal_checkout',
        'lama_menginap',
        'jumlah_penghuni',
        'keterangan',
        'status',
        'petugas_checkin_id',
        'petugas_checkout_id',
        'checked_in_at',
        'checked_out_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_checkin' => 'date',
            'tanggal_rencana_checkout' => 'date',
            'tanggal_checkout' => 'date',
            'lama_menginap' => 'integer',
            'jumlah_penghuni' => 'integer',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function tamuRombongan()
    {
        return $this->belongsTo(TamuRombongan::class);
    }

    public function kategoriTamu()
    {
        return $this->belongsTo(KategoriTamu::class);
    }

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function petugasCheckin()
    {
        return $this->belongsTo(User::class, 'petugas_checkin_id');
    }

    public function petugasCheckout()
    {
        return $this->belongsTo(User::class, 'petugas_checkout_id');
    }
}
