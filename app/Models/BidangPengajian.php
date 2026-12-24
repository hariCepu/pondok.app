<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BidangPengajian extends Model
{
    protected $table = 'bidang_pengajians';

    protected $fillable = [
        'nama',
        'keterangan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function progressPengajians(): HasMany
    {
        return $this->hasMany(ProgressPengajian::class);
    }
}
