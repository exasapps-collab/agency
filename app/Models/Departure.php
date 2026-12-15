<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departure extends Model
{
    protected $fillable = [
        'placement_id', 'branch_id', 'departure_number', 'status',
        'scheduled_departure_at', 'actual_departure_at',
        'scheduled_arrival_at', 'actual_arrival_at',
        'origin_port_or_airport', 'destination_port_or_airport',
        'emergency_contact_snapshot', 'pic_user_id', 'status_reason', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_departure_at' => 'datetime',
            'actual_departure_at' => 'datetime',
            'scheduled_arrival_at' => 'datetime',
            'actual_arrival_at' => 'datetime',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function travelDetails(): HasMany
    {
        return $this->hasMany(TravelDetail::class)->orderBy('segment_order');
    }
}
