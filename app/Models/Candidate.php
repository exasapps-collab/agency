<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'branch_id',
        'registration_number',
        'full_name',
        'photo_file_id',
        'birth_place',
        'birth_date',
        'gender',
        'nationality_country_id',
        'national_id_encrypted',
        'national_id_masked',
        'email',
        'phone_primary',
        'placement_track_id',
        'preferred_position_id',
        'referral_source',
        'status_id',
        'status_reason',
        'registered_by',
    ];

    protected $hidden = [
        'national_id_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function scopeForUserBranch(Builder $query, User $user): Builder
    {
        if ($user->hasGlobalAccess()) {
            return $query;
        }

        if ($user->isCandidate()) {
            return $query->where('user_id', $user->id);
        }

        return $query->where('branch_id', $user->branch_id);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function nationality(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'nationality_country_id');
    }

    public function placementTrack(): BelongsTo
    {
        return $this->belongsTo(PlacementTrack::class);
    }

    public function preferredPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class, 'preferred_position_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(CandidateStatus::class, 'status_id');
    }

    public function consents(): HasMany
    {
        return $this->hasMany(CandidateConsent::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(CandidateStatusHistory::class)->latest('created_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(CandidateEducation::class)->orderByDesc('end_year');
    }

    public function workExperiences(): HasMany
    {
        return $this->hasMany(CandidateWorkExperience::class)->orderByDesc('start_date');
    }

    public function languages(): HasMany
    {
        return $this->hasMany(CandidateLanguage::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(CandidateSkill::class);
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(CandidateEmergencyContact::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CandidateAddress::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CandidateNote::class)->latest('created_at');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(CandidateApplication::class)->latest('applied_at');
    }
}
