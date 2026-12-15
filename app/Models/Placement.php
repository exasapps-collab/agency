<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Placement extends Model
{
    protected $fillable = [
        'candidate_id', 'candidate_application_id', 'branch_id', 'placement_track_id',
        'employer_id', 'agency_partner_id', 'job_position_id', 'country_id',
        'status', 'confirmed_start_date', 'actual_end_date', 'pic_user_id',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_start_date' => 'date',
            'actual_end_date' => 'date',
        ];
    }

    public function scopeForUserBranch(Builder $query, User $user): Builder
    {
        if ($user->hasGlobalAccess()) {
            return $query;
        }

        return $query->where('branch_id', $user->branch_id);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(CandidateApplication::class, 'candidate_application_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function placementTrack(): BelongsTo
    {
        return $this->belongsTo(PlacementTrack::class);
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function jobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function cruiseAssignment(): HasOne
    {
        return $this->hasOne(CruiseAssignment::class);
    }

    public function hospitalityAssignment(): HasOne
    {
        return $this->hasOne(HospitalityAssignment::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(PlacementContract::class)->latest('version_number');
    }

    public function preDepartureChecklist(): HasOne
    {
        return $this->hasOne(PreDepartureChecklist::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class)->latest('created_at');
    }
}
