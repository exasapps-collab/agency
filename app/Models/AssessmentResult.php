<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentResult extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'candidate_application_id',
        'interview_id',
        'assessment_type',
        'score',
        'max_score',
        'result',
        'evaluator_name',
        'evaluated_by',
        'evaluated_at',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'evaluated_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(CandidateApplication::class, 'candidate_application_id');
    }
}
