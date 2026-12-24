<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemKebersihan extends Model
{
    protected $table = 'item_kebersihans';

    protected $fillable = [
        'fasilitas_kebersihan_id',
        'nama_item',
    ];

    public function fasilitas()
    {
        return $this->belongsTo(FasilitasKebersihan::class, 'fasilitas_kebersihan_id');
    }
}
