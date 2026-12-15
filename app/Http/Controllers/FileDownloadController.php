<?php

namespace App\Http\Controllers;

use App\Models\CandidateDocument;
use App\Models\DocumentVerificationHistory;
use App\Models\FileAttachment;
use App\Services\AuditLogService;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    public function __construct(
        private readonly FileStorageService $fileStorageService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function download(Request $request, string $uuid): StreamedResponse
    {
        $attachment = FileAttachment::query()->where('uuid', $uuid)->firstOrFail();
        $user = $request->user();

        // Find owning CandidateDocument (either current file or historical version)
        $document = CandidateDocument::query()
            ->with(['candidate', 'documentType'])
            ->where('current_file_id', $attachment->id)
            ->first();

        if (! $document) {
            $history = DocumentVerificationHistory::query()
                ->with(['candidateDocument.candidate', 'candidateDocument.documentType'])
                ->where('file_attachment_id', $attachment->id)
                ->first();
            $document = $history?->candidateDocument;
        }

        if ($document) {
            Gate::forUser($user)->authorize('download', $document);

            if ($document->documentType?->is_sensitive || $user->isStaff()) {
                $this->auditLogService->record(
                    event: 'document.downloaded',
                    auditable: $document,
                    newValues: ['file_uuid' => $attachment->uuid, 'original_name' => $attachment->original_name],
                    userId: $user->id,
                    branchId: $document->candidate->branch_id,
                );
            }

            return $this->fileStorageService->download($attachment);
        }

        // Fallback: only uploader or super_admin may download unlinked attachments
        if ($attachment->uploaded_by !== $user->id && ! $user->hasRole('super_admin')) {
            abort(403, 'Anda tidak memiliki izin mengunduh file ini.');
        }

        return $this->fileStorageService->download($attachment);
    }
}
