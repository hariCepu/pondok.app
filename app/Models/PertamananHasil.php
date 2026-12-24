<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PertamananHasil extends Model
{
    public const KATEGORI_PERKEBUNAN = 'perkebunan';

    public const KATEGORI_PETERNAKAN = 'peternakan';

    public const KATEGORI_PERIKANAN = 'perikanan';

    protected $table = 'pertamanan_hasils';

    protected $fillable = [
        'tanggal',
        'lokasi_id',
        'kategori',
        'nama_hasil',
        'jumlah',
        'satuan',
        'harga_jual',
        'total',
        'keterangan',
        'dokumentasi',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public static function kategoriLabels(): array
    {
        return [
            self::KATEGORI_PERKEBUNAN => 'Perkebunan',
            self::KATEGORI_PETERNAKAN => 'Peternakan',
            self::KATEGORI_PERIKANAN => 'Perikanan',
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

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(PertamananLokasi::class, 'lokasi_id');
    }
}
