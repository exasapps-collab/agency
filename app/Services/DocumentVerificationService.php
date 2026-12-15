<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class DocumentVerificationService
{
    public function __construct(
        private readonly FileStorageService $fileStorageService,
        private readonly DocumentMaskingService $maskingService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function upload(Candidate $candidate, array $data, UploadedFile $file, User $actor): CandidateDocument
    {
        return DB::transaction(function () use ($candidate, $data, $file, $actor): CandidateDocument {
            $docType = DocumentType::query()->findOrFail($data['document_type_id']);
            $attachment = $this->fileStorageService->storePrivateDocument($file, $actor, 'documents');

            $existing = CandidateDocument::query()
                ->where('candidate_id', $candidate->id)
                ->where('document_type_id', $docType->id)
                ->first();

            $plainNumber = $data['document_number'] ?? null;
            $encryptedNumber = $plainNumber ? $this->maskingService->encrypt($plainNumber) : $existing?->document_number_encrypted;
            $maskedNumber = $plainNumber
                ? ($docType->requires_masking ? $this->maskingService->mask($plainNumber) : trim($plainNumber))
                : $existing?->document_number_masked;

            $previousStatus = $existing?->verification_status;

            if ($existing) {
                $existing->update([
                    'document_number_encrypted' => $encryptedNumber,
                    'document_number_masked' => $maskedNumber,
                    'issuing_authority' => $data['issuing_authority'] ?? $existing->issuing_authority,
                    'issued_date' => $data['issued_date'] ?? $existing->issued_date,
                    'expiry_date' => $data['expiry_date'] ?? $existing->expiry_date,
                    'current_file_id' => $attachment->id,
                    'version_number' => $existing->version_number + 1,
                    'verification_status' => 'pending_review',
                    'verified_by' => null,
                    'verified_at' => null,
                    'verification_notes' => null,
                    'uploaded_by' => $actor->id,
                ]);
                $document = $existing->refresh();
            } else {
                $document = CandidateDocument::create([
                    'candidate_id' => $candidate->id,
                    'document_type_id' => $docType->id,
                    'document_number_encrypted' => $encryptedNumber,
                    'document_number_masked' => $maskedNumber,
                    'issuing_authority' => $data['issuing_authority'] ?? null,
                    'issued_date' => $data['issued_date'] ?? null,
                    'expiry_date' => $data['expiry_date'] ?? null,
                    'current_file_id' => $attachment->id,
                    'version_number' => 1,
                    'verification_status' => 'pending_review',
                    'uploaded_by' => $actor->id,
                ]);
            }

            DocumentVerificationHistory::create([
                'candidate_document_id' => $document->id,
                'file_attachment_id' => $attachment->id,
                'version_number' => $document->version_number,
                'from_status' => $previousStatus,
                'to_status' => 'pending_review',
                'notes' => $existing ? 'Unggah versi revisi dokumen (v'.$document->version_number.')' : 'Unggah dokumen awal (v1)',
                'acted_by' => $actor->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: $existing ? 'document.reuploaded' : 'document.uploaded',
                auditable: $document,
                oldValues: $previousStatus ? ['verification_status' => $previousStatus] : null,
                newValues: [
                    'document_type_id' => $docType->id,
                    'version_number' => $document->version_number,
                    'verification_status' => 'pending_review',
                ],
                userId: $actor->id,
                branchId: $candidate->branch_id,
            );

            return $document;
        });
    }

    public function review(CandidateDocument $document, string $decision, ?string $notes, User $officer): CandidateDocument
    {
        return DB::transaction(function () use ($document, $decision, $notes, $officer): CandidateDocument {
            $oldStatus = $document->verification_status;

            $document->update([
                'verification_status' => $decision,
                'verified_by' => $officer->id,
                'verified_at' => now(),
                'verification_notes' => $notes,
            ]);

            DocumentVerificationHistory::create([
                'candidate_document_id' => $document->id,
                'file_attachment_id' => $document->current_file_id,
                'version_number' => $document->version_number,
                'from_status' => $oldStatus,
                'to_status' => $decision,
                'notes' => $notes,
                'acted_by' => $officer->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: "document.{$decision}",
                auditable: $document,
                oldValues: ['verification_status' => $oldStatus],
                newValues: ['verification_status' => $decision, 'notes' => $notes],
                userId: $officer->id,
                branchId: $document->candidate->branch_id,
            );

            return $document->refresh();
        });
    }
}
