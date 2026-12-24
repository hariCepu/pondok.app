<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkpStockMovement extends Model
{
    protected $table = 'ukp_stock_movements';

    protected $fillable = [
        'obat_id',
        'unit_ukp_id',
        'tanggal',
        'jam',
        'jenis',
        'jumlah_masuk',
        'jumlah_keluar',
        'stok_sebelum',
        'stok_sesudah',
        'sumber',
        'tujuan',
        'pasien_kesehatan_id',
        'petugas_id',
        'referensi',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(UkpObat::class, 'obat_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
    }

    public function pasienKesehatan(): BelongsTo
    {
        return $this->belongsTo(UkpPasienKesehatan::class);
    }

    public static function jenisLabels(): array
    {
        return [
            'masuk' => 'Obat Masuk',
            'keluar' => 'Obat Keluar',
            'pemberian_pasien' => 'Pemberian ke Pasien',
            'transfer_masuk' => 'Transfer Masuk',
            'transfer_keluar' => 'Transfer Keluar',
            'rusak' => 'Obat Rusak',
            'kadaluarsa' => 'Obat Kadaluarsa',
            'penyesuaian' => 'Penyesuaian Stok',
        ];
    }
}
