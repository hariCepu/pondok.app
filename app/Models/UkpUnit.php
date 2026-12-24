<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpUnit extends Model
{
    protected $table = 'ukp_units';

    protected $fillable = [
        'kode',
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

    public function pasienKesehatans(): HasMany
    {
        return $this->hasMany(UkpPasienKesehatan::class, 'unit_ukp_id');
    }

    public function kamars(): HasMany
    {
        return $this->hasMany(UkpKamar::class, 'unit_ukp_id');
    }

    public function obats(): HasMany
    {
        return $this->hasMany(UkpObat::class, 'unit_ukp_id');
    }
}
