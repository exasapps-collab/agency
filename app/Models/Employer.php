<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'employer_type',
        'country_id',
        'address',
        'contact_person_name',
        'contact_email',
        'contact_phone',
        'verification_status',
        'verified_by',
        'verified_at',
        'agreement_start_date',
        'agreement_end_date',
        'source_info',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'agreement_start_date' => 'date',
            'agreement_end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function cruiseShips(): HasMany
    {
        return $this->hasMany(CruiseShip::class);
    }

    public function hospitalityFacilities(): HasMany
    {
        return $this->hasMany(HospitalityFacility::class);
    }

    public function jobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class);
    }
}
