<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserSantri extends Pivot
{
    protected $table = 'user_santri';

    protected $fillable = [
        'user_id',
        'santri_id',
        'hubungan',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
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
