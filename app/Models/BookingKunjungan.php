<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingKunjungan extends Model
{
    protected $fillable = [
        'nama_rombongan',
        'ketua_rombongan',
        'nomor_hp_ketua',
        'asal',
        'jumlah_laki_dewasa',
        'jumlah_wanita_dewasa',
        'jumlah_anak_anak',
        'total_tamu',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_laki_dewasa' => 'integer',
            'jumlah_wanita_dewasa' => 'integer',
            'jumlah_anak_anak' => 'integer',
            'total_tamu' => 'integer',
        ];
    }

    public function tamuRombongan()
    {
        return $this->hasOne(TamuRombongan::class, 'booking_kunjungan_id');
    }
}
