<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateConsent;
use App\Models\CandidateStatus;
use App\Models\CandidateStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CandidateWorkflowService
{
    public function __construct(
        private readonly SequenceNumberService $sequenceService,
        private readonly DocumentMaskingService $maskingService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function registerByStaff(array $data, User $staff, ?string $ipAddress = null): Candidate
    {
        return DB::transaction(function () use ($data, $staff, $ipAddress): Candidate {
            $branchId = $staff->hasGlobalAccess() && ! empty($data['branch_id'])
                ? (int) $data['branch_id']
                : (int) $staff->branch_id;

            $branch = Branch::query()->where('is_active', true)->findOrFail($branchId);
            $initialStatus = CandidateStatus::query()->where('code', 'registered')->firstOrFail();

            $regNumber = $this->sequenceService->nextCandidateRegistrationNumber($branch->code);

            $plainNationalId = $data['national_id'] ?? null;

            $candidate = Candidate::create([
                'branch_id' => $branch->id,
                'registration_number' => $regNumber,
                'full_name' => $data['full_name'],
                'birth_place' => $data['birth_place'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'] ?? null,
                'nationality_country_id' => $data['nationality_country_id'],
                'national_id_encrypted' => $this->maskingService->encrypt($plainNationalId),
                'national_id_masked' => $this->maskingService->mask($plainNationalId),
                'email' => $data['email'] ?? null,
                'phone_primary' => $data['phone_primary'],
                'placement_track_id' => $data['placement_track_id'],
                'preferred_position_id' => $data['preferred_position_id'] ?? null,
                'referral_source' => $data['referral_source'] ?? null,
                'status_id' => $initialStatus->id,
                'registered_by' => $staff->id,
            ]);

            CandidateStatusHistory::create([
                'candidate_id' => $candidate->id,
                'from_status_id' => null,
                'to_status_id' => $initialStatus->id,
                'reason' => 'Pendaftaran kandidat oleh staf cabang '.$branch->code,
                'changed_by' => $staff->id,
                'created_at' => now(),
            ]);

            if (! empty($data['privacy_consent'])) {
                CandidateConsent::create([
                    'candidate_id' => $candidate->id,
                    'privacy_policy_version' => 'v1.0-2026',
                    'purpose' => 'Pemrosesan data pribadi untuk rekrutmen, verifikasi dokumen, dan penempatan kerja.',
                    'consent_method' => 'signed_form',
                    'consented_at' => now(),
                    'ip_address' => $ipAddress,
                    'recorded_by' => $staff->id,
                    'created_at' => now(),
                ]);
            }

            $this->auditLogService->record(
                event: 'candidate.registered_staff',
                auditable: $candidate,
                newValues: [
                    'registration_number' => $regNumber,
                    'branch_id' => $branch->id,
                    'placement_track_id' => $candidate->placement_track_id,
                ],
                userId: $staff->id,
                branchId: $branch->id,
            );

            return $candidate;
        });
    }

    public function transitionStatus(Candidate $candidate, int $toStatusId, string $reason, User $actor): Candidate
    {
        return DB::transaction(function () use ($candidate, $toStatusId, $reason, $actor): Candidate {
            $oldStatusId = $candidate->status_id;

            $candidate->update([
                'status_id' => $toStatusId,
                'status_reason' => $reason,
            ]);

            CandidateStatusHistory::create([
                'candidate_id' => $candidate->id,
                'from_status_id' => $oldStatusId,
                'to_status_id' => $toStatusId,
                'reason' => $reason,
                'changed_by' => $actor->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: 'candidate.status_changed',
                auditable: $candidate,
                oldValues: ['status_id' => $oldStatusId],
                newValues: ['status_id' => $toStatusId, 'reason' => $reason],
                userId: $actor->id,
                branchId: $candidate->branch_id,
            );

            return $candidate->refresh();
        });
    }
}
