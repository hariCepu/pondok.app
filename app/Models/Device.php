<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'devices';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'device_code',
        'name',
        'location',
        'ip_address',
        'server_url',
        'mac_address',
        'serial_number',
        'description',
        'last_seen_at',
        'is_active',

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'is_active' => 'boolean',

        'last_seen_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION RFID LOGS
    |--------------------------------------------------------------------------
    */

    public function rfidLogs(): HasMany
    {
        return $this->hasMany(
            RfidLog::class,
            'device_code',
            'device_code'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS ONLINE
    |--------------------------------------------------------------------------
    */

    public function isOnline(): bool
    {
        if (! $this->last_seen_at) {
            return false;
        }

        return $this->last_seen_at
            ->gt(now()->subMinutes(1));
    }
}

