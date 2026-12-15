<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'has_expiry', 'expiry_reminder_days',
        'is_sensitive', 'requires_masking', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_expiry' => 'boolean',
            'is_sensitive' => 'boolean',
            'requires_masking' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
