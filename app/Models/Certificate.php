<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'candidate_id', 'training_participant_id', 'certificate_source',
        'certificate_name', 'certificate_number', 'issuing_body',
        'issued_date', 'expiry_date', 'file_attachment_id', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date',
            'expiry_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function fileAttachment(): BelongsTo
    {
        return $this->belongsTo(FileAttachment::class);
    }
}
