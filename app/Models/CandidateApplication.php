<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateApplication extends Model
{
    protected $fillable = [
        'candidate_id',
        'job_order_id',
        'branch_id',
        'current_stage_id',
        'status',
        'status_reason',
        'applied_at',
        'applied_by',
    ];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime'];
    }

    public function scopeForUserBranch(Builder $query, User $user): Builder
    {
        if ($user->hasGlobalAccess()) {
            return $query;
        }

        if ($user->isCandidate()) {
            return $query->whereHas('candidate', fn ($q) => $q->where('user_id', $user->id));
        }

        return $query->where('branch_id', $user->branch_id);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function jobOrder(): BelongsTo
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function currentStage(): BelongsTo
    {
        return $this->belongsTo(RecruitmentStage::class, 'current_stage_id');
    }

    public function stageHistories(): HasMany
    {
        return $this->hasMany(CandidateStageHistory::class)->latest('created_at');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->latest('scheduled_at');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(AssessmentResult::class)->latest('evaluated_at');
    }

    public function selectionDecisions(): HasMany
    {
        return $this->hasMany(SelectionDecision::class)->latest('decided_at');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'applied' => 'Melamar',
            'screening' => 'Screening',
            'interview_scheduled' => 'Dijadwalkan Interview',
            'assessed' => 'Sudah Dinilai',
            'shortlisted' => 'Cadangan / Shortlist',
            'offered' => 'Ditawarkan (Lolos)',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'withdrawn' => 'Mengundurkan Diri',
            default => $this->status,
        };
    }
}
