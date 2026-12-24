<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $table = 'pelanggarans';

    protected $fillable = [
        'santri_id',
        'jenis_pelanggaran_id',
        'tanggal',
        'keterangan',
        'tampil_ke_wali',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tampil_ke_wali' => 'boolean',
        ];
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function jenisPelanggaran()
    {
        return $this->belongsTo(JenisPelanggaran::class);
    }

    public function pembinaans()
    {
        return $this->hasMany(Pembinaan::class);
    }
}
