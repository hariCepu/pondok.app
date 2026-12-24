<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistKebersihanItem extends Model
{
    protected $table = 'checklist_kebersihan_items';

    protected $fillable = [
        'checklist_kebersihan_id',
        'item_kebersihan_id',
        'is_checked',
        'catatan',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    public function checklist()
    {
        return $this->belongsTo(ChecklistKebersihan::class, 'checklist_kebersihan_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemKebersihan::class, 'item_kebersihan_id');
    }
}
