<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamars';

    protected $fillable = [
        'nama',
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }
}
