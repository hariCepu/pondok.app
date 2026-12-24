<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Qrcode extends Model
{
    protected $table = 'qrcodes';

    protected $fillable = [
        'code',
        'tamu_id',
        'status',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
        ];
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }
}
