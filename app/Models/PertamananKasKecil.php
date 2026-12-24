<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PertamananKasKecil extends Model
{
    public const JENIS_DEBIT = 'debit';

    public const JENIS_KREDIT = 'kredit';

    protected $table = 'pertamanan_kas_kecils';

    protected $fillable = [
        'tanggal',
        'jenis',
        'nominal',
        'keterangan',
        'bukti_kwitansi',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public static function jenisLabels(): array
    {
        return [
            self::JENIS_DEBIT => 'DEBIT (Pemasukan)',
            self::JENIS_KREDIT => 'KREDIT (Pengeluaran)',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->created_by) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(function (self $model) {
            $model->updated_by = Auth::id();
        });
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
