<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotifikasiWali extends Model
{
    protected $table = 'notifikasi_walis';

    protected $fillable = [
        'user_id',
        'santri_id',
        'tipe',
        'judul',
        'pesan',
        'data',
        'dibaca',
        'dibaca_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'dibaca' => 'boolean',
            'dibaca_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
