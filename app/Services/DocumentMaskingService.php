<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class DocumentMaskingService
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function encrypt(?string $plainValue): ?string
    {
        if ($plainValue === null || trim($plainValue) === '') {
            return null;
        }

        return Crypt::encryptString(trim($plainValue));
    }

    public function mask(?string $plainValue, int $visibleTail = 4): ?string
    {
        if ($plainValue === null || trim($plainValue) === '') {
            return null;
        }

        $clean = trim($plainValue);
        $length = mb_strlen($clean);

        if ($length <= $visibleTail) {
            return str_repeat('*', $length);
        }

        return str_repeat('*', max(4, $length - $visibleTail)).mb_substr($clean, -$visibleTail);
    }

    public function reveal(string $encryptedValue, Model $auditable, string $fieldLabel): string
    {
        $plain = Crypt::decryptString($encryptedValue);

        $this->auditLogService->record(
            event: 'security.unmasked_value_viewed',
            auditable: $auditable,
            newValues: ['field' => $fieldLabel],
        );

        return $plain;
    }
}
