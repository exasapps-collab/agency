<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentVerificationHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'candidate_document_id',
        'file_attachment_id',
        'version_number',
        'from_status',
        'to_status',
        'notes',
        'acted_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function candidateDocument(): BelongsTo
    {
        return $this->belongsTo(CandidateDocument::class);
    }

    public function fileAttachment(): BelongsTo
    {
        return $this->belongsTo(FileAttachment::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}
