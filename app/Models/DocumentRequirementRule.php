<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRequirementRule extends Model
{
    protected $fillable = [
        'document_type_id',
        'placement_track_id',
        'job_position_id',
        'employer_id',
        'country_id',
        'is_mandatory',
        'min_validity_days_before_departure',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function placementTrack(): BelongsTo
    {
        return $this->belongsTo(PlacementTrack::class);
    }

    public function jobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
