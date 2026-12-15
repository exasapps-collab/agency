<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyExpense extends Model
{
    protected $fillable = [
        'expense_number', 'branch_id', 'expense_category', 'description',
        'currency_id', 'amount', 'expense_date', 'payment_method',
        'reference_number', 'receipt_file_id', 'status', 'recorded_by',
        'approved_by', 'approved_at', 'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
