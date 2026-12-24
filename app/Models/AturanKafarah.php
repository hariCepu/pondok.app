<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanKafarah extends Model
{
    protected $table = 'aturan_kafarahs';

    protected $fillable = [
        'jenis_pelanggaran_id',
        'konsekuensi',
        'bentuk_pembinaan',
        'poin_batas',
        'tanggal_mulai',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'aktif' => 'boolean',
        ];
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
