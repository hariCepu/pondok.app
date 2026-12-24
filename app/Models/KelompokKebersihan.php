<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelompokKebersihan extends Model
{
    protected $table = 'kelompok_kebersihans';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function fasilitas()
    {
        return $this->hasMany(FasilitasKebersihan::class);
    }

    public function checklists()
    {
        return $this->hasMany(ChecklistKebersihan::class);
    }
}
