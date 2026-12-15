<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementIssue extends Model
{
    protected $fillable = [
        'placement_id', 'reported_date', 'issue_category', 'severity',
        'is_confidential', 'description', 'resolution_notes', 'status',
        'reported_by', 'assigned_to', 'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_date' => 'date',
            'is_confidential' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }
}
