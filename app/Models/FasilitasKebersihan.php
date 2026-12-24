<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasKebersihan extends Model
{
    protected $table = 'fasilitas_kebersihans';

    protected $fillable = [
        'kelompok_kebersihan_id',
        'nama_fasilitas',
    ];

    public function kelompok()
    {
        return $this->belongsTo(KelompokKebersihan::class, 'kelompok_kebersihan_id');
    }

    public function items()
    {
        return $this->hasMany(ItemKebersihan::class);
    }
}
