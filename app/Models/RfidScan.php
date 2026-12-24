<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfidScan extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'rfid_scans';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'santri_id',

        'device_code',

        'uid',

        'scan_type',

        'status',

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
    | STATUS LABEL
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {

            'masuk' => 'Masuk',

            'keluar' => 'Keluar',

            default => '-',

        };
    }
}
