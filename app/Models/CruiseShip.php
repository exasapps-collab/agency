<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CruiseShip extends Model
{
    protected $fillable = [
        'employer_id',
        'ship_name',
        'imo_number',
        'flag_country_id',
        'capacity_crew',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function flagCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'flag_country_id');
    }
}
