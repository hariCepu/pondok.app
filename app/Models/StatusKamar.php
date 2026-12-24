<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusKamar extends Model
{
    protected $table = 'status_kamars';

    protected $fillable = [
        'nama',
        'warna',
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }
}
