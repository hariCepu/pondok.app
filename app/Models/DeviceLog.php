<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceLog extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'device_logs';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'santri_id',

        'device_code',

        'uid',

        'type',

        'value',

        'action',

        'ip_address',

        'scanned_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'scanned_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION SANTRI
    |--------------------------------------------------------------------------
    */

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION DEVICE
    |--------------------------------------------------------------------------
    */

    public function device(): BelongsTo
    {
        return $this->belongsTo(
            Device::class,
            'device_code',
            'device_code'
        );
    }
}
