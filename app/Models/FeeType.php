<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeType extends Model
{
    protected $fillable = ['code', 'name', 'default_bill_to', 'is_refundable', 'description', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_refundable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
