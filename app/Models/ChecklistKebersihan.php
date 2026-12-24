<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistKebersihan extends Model
{
    protected $table = 'checklist_kebersihans';

    protected $fillable = [
        'kelompok_kebersihan_id',
        'tanggal',
        'periode',
        'koordinator',
        'foto',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kelompok()
    {
        return $this->belongsTo(KelompokKebersihan::class, 'kelompok_kebersihan_id');
    }

    public function items()
    {
        return $this->hasMany(ChecklistKebersihanItem::class);
    }
}
