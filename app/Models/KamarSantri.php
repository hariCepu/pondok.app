<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KamarSantri extends Model
{
    protected $table = 'kamar_santris';

    protected $fillable = [
        'nama_kamar',
        'keterangan',
    ];

    public function santris()
    {
        return $this->hasMany(Santri::class);
    }
}