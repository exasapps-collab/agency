<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'candidate_id',
        'from_status_id',
        'to_status_id',
        'reason',
        'changed_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function fromStatus(): BelongsTo
    {
        return $this->belongsTo(CandidateStatus::class, 'from_status_id');
    }

    public function toStatus(): BelongsTo
    {
        return $this->belongsTo(CandidateStatus::class, 'to_status_id');
    }
}
