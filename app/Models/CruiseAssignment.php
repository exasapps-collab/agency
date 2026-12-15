<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CruiseAssignment extends Model
{
    protected $fillable = [
        'placement_id', 'cruise_ship_id', 'joining_date', 'port_of_embarkation',
        'port_of_disembarkation', 'embarkation_country_id', 'joining_itinerary',
        'sign_on_date', 'sign_off_date', 'rotation_number',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'sign_on_date' => 'date',
            'sign_off_date' => 'date',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function cruiseShip(): BelongsTo
    {
        return $this->belongsTo(CruiseShip::class);
    }
}
