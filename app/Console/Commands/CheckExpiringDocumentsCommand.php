<?php

namespace App\Console\Commands;

use App\Models\CandidateDocument;
use App\Models\DocumentVerificationHistory;
use App\Services\AuditLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckExpiringDocumentsCommand extends Command
{
    protected $signature = 'omna:check-expiring-documents';

    protected $description = 'Tandai dokumen kandidat yang telah melewati tanggal kedaluwarsa sebagai expired';

    public function __construct(private readonly AuditLogService $auditLogService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $expiredDocs = CandidateDocument::query()
            ->with('candidate')
            ->where('verification_status', 'verified')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->get();

        $count = 0;

        foreach ($expiredDocs as $doc) {
            DB::transaction(function () use ($doc): void {
                $doc->update(['verification_status' => 'expired']);

                DocumentVerificationHistory::create([
                    'candidate_document_id' => $doc->id,
                    'file_attachment_id' => $doc->current_file_id,
                    'version_number' => $doc->version_number,
                    'from_status' => 'verified',
                    'to_status' => 'expired',
                    'notes' => 'Ditandai kedaluwarsa otomatis oleh sistem karena melewati tanggal berlaku.',
                    'acted_by' => null,
                    'created_at' => now(),
                ]);

                $this->auditLogService->record(
                    event: 'document.auto_expired',
                    auditable: $doc,
                    oldValues: ['verification_status' => 'verified'],
                    newValues: ['verification_status' => 'expired', 'expiry_date' => $doc->expiry_date?->toDateString()],
                    userId: null,
                    branchId: $doc->candidate->branch_id,
                );
            });

            $count++;
        }

        $this->info("Pemeriksaan selesai: {$count} dokumen ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
