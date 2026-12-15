<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostPlacementCheckin extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'placement_id', 'checkin_date', 'checkin_type',
        'worker_status_summary', 'notes', 'recorded_by', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'checkin_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }
}
