<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreDepartureChecklist extends Model
{
    protected $fillable = [
        'placement_id', 'placement_track_id', 'briefing_completed_at',
        'briefing_officer_id', 'readiness_status', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'briefing_completed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PreDepartureChecklistItem::class)->orderBy('id');
    }
}
