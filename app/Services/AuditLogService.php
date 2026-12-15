<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    private const SENSITIVE_KEYS = [
        'password',
        'remember_token',
        'national_id_encrypted',
        'document_number_encrypted',
    ];

    public function record(
        string $event,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null,
        ?int $branchId = null,
    ): ActivityLog {
        $user = Auth::user();
        $request = request();

        return ActivityLog::create([
            'user_id' => $userId ?? $user?->id,
            'branch_id' => $branchId ?? $user?->branch_id,
            'event' => $event,
            'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues ? $this->redact($oldValues) : null,
            'new_values' => $newValues ? $this->redact($newValues) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $request?->userAgent(), 0, 255) ?: null,
            'created_at' => now(),
        ]);
    }

    private function redact(array $data): array
    {
        return Arr::except($data, self::SENSITIVE_KEYS);
    }
}
