<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FileAttachment extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'uuid',
        'disk',
        'storage_path',
        'original_name',
        'mime_type',
        'file_size_bytes',
        'sha256_checksum',
        'uploaded_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
