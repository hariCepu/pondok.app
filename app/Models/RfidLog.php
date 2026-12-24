<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfidLog extends Model
{
    protected $table = 'rfid_logs';

    protected $fillable = [
        'device_code',
        'uid',
        'santri_id',
        'status',
        'description',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
