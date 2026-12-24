<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamars';

    protected $fillable = [
        'nama_kamar',
        'tipe_kamar_id',
        'status_kamar_id',
        'kategori_tamu_id',
        'keterangan',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function statusKamar()
    {
        return $this->belongsTo(StatusKamar::class);
    }

    public function kategoriTamu()
    {
        return $this->belongsTo(KategoriTamu::class);
    }

    public function tamus()
    {
        return $this->hasMany(Tamu::class);
    }
}
