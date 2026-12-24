<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkpEventKesehatan extends Model
{
    protected $table = 'ukp_event_kesehatans';

    protected $fillable = [
        'kegiatan_id',
        'nama_event',
        'tanggal_event',
        'lokasi_event',
        'penanggung_jawab_id',
        'petugas_kesehatan',
        'catatan',
        'aktif',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
            'petugas_kesehatan' => 'array',
            'aktif' => 'boolean',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'penanggung_jawab_id');
    }

    public function pasienEvents(): HasMany
    {
        return $this->hasMany(UkpPasienEvent::class, 'event_kesehatan_id');
    }
}
