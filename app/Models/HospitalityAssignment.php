<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalityAssignment extends Model
{
    protected $fillable = [
        'placement_id', 'hospitality_facility_id', 'work_city', 'work_address',
        'expected_start_date', 'probation_end_date', 'accommodation_provided', 'arrival_pickup_notes',
    ];

    protected function casts(): array
    {
        return [
            'expected_start_date' => 'date',
            'probation_end_date' => 'date',
            'accommodation_provided' => 'boolean',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(HospitalityFacility::class, 'hospitality_facility_id');
    }
}
