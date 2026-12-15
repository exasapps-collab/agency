<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repatriation extends Model
{
    protected $fillable = [
        'placement_id', 'repatriation_type', 'reason', 'departure_date',
        'arrival_date', 'origin_location', 'destination_location', 'handled_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'arrival_date' => 'date',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }
}
