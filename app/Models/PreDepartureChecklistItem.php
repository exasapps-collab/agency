<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreDepartureChecklistItem extends Model
{
    protected $fillable = [
        'pre_departure_checklist_id', 'item_code', 'item_name',
        'is_mandatory', 'is_completed', 'completed_by', 'completed_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(PreDepartureChecklist::class, 'pre_departure_checklist_id');
    }
}
