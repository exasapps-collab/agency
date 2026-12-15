<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateDocument extends Model
{
    protected $fillable = [
        'candidate_id',
        'document_type_id',
        'document_number_encrypted',
        'document_number_masked',
        'issuing_authority',
        'issued_date',
        'expiry_date',
        'current_file_id',
        'version_number',
        'verification_status',
        'verified_by',
        'verified_at',
        'verification_notes',
        'uploaded_by',
    ];

    protected $hidden = [
        'document_number_encrypted',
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

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function currentFile(): BelongsTo
    {
        return $this->belongsTo(FileAttachment::class, 'current_file_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(DocumentVerificationHistory::class)->latest('created_at');
    }

    public function statusLabel(): string
    {
        return match ($this->verification_status) {
            'pending_review' => 'Menunggu Pemeriksaan',
            'verified' => 'Valid',
            'revision_required' => 'Perlu Perbaikan',
            'rejected' => 'Ditolak',
            'expired' => 'Kedaluwarsa',
            default => $this->verification_status,
        };
    }
}
