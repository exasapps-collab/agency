<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelDetail extends Model
{
    protected $fillable = [
        'departure_id', 'segment_order', 'transport_mode', 'carrier_name',
        'flight_or_trip_number', 'booking_reference', 'departure_location',
        'arrival_location', 'departure_time', 'arrival_time', 'ticket_file_id',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime',
            'arrival_time' => 'datetime',
        ];
    }

    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }
}
