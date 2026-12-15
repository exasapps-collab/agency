<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateLanguage extends Model
{
    protected $fillable = [
        'candidate_id',
        'language_name',
        'proficiency_level',
        'assessment_score',
        'assessed_by',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return ['assessed_at' => 'datetime'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
