<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTamu extends Model
{
    protected $table = 'kategori_tamus';

    protected $fillable = [
        'nama',
    ];

    public function tamus()
    {
        return $this->hasMany(Tamu::class);
    }
}
