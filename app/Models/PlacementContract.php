<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementContract extends Model
{
    protected $fillable = [
        'placement_id', 'contract_number', 'version_number', 'salary_amount',
        'currency_id', 'start_date', 'end_date', 'duration_months', 'key_terms',
        'candidate_signed_at', 'employer_signed_at', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'salary_amount' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'candidate_signed_at' => 'datetime',
            'employer_signed_at' => 'datetime',
        ];
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
