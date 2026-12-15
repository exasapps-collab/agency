<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateConsent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'candidate_id',
        'privacy_policy_version',
        'purpose',
        'consent_method',
        'consented_at',
        'revoked_at',
        'revocation_reason',
        'consent_file_id',
        'ip_address',
        'recorded_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
            'revoked_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
