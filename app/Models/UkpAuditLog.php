<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpAuditLog extends Model
{
    protected $table = 'ukp_audit_logs';

    protected $fillable = [
        'module',
        'action',
        'record_id',
        'data_sebelum',
        'data_sesudah',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'data_sebelum' => 'array',
            'data_sesudah' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
