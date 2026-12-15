<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateConsent;
use App\Models\CandidateStatus;
use App\Models\CandidateStatusHistory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CandidateRegistrationService
{
    public function __construct(
        private readonly SequenceNumberService $sequenceService,
        private readonly AuditLogService $auditLogService,
    ) {}

    /**
     * Self-registration from the Candidate Portal.
     */
    public function registerFromPortal(array $data, ?string $ipAddress = null): User
    {
        return DB::transaction(function () use ($data, $ipAddress): User {
            $branch = Branch::query()->where('is_active', true)->findOrFail($data['branch_id']);
            $initialStatus = CandidateStatus::query()->where('code', 'registered')->firstOrFail();
            $candidateRole = Role::query()->where('name', 'candidate')->firstOrFail();

            $user = User::create([
                'branch_id' => $branch->id,
                'name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone_primary'],
                'user_type' => 'candidate',
                'is_active' => true,
            ]);

            $user->roles()->attach($candidateRole->id, ['branch_id' => $branch->id]);

            $registrationNumber = $this->sequenceService->nextCandidateRegistrationNumber($branch->code);

            $candidate = Candidate::create([
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'registration_number' => $registrationNumber,
                'full_name' => $data['full_name'],
                'nationality_country_id' => $data['nationality_country_id'],
                'email' => $data['email'],
                'phone_primary' => $data['phone_primary'],
                'placement_track_id' => $data['placement_track_id'],
                'status_id' => $initialStatus->id,
                'registered_by' => $user->id,
            ]);

            CandidateStatusHistory::create([
                'candidate_id' => $candidate->id,
                'from_status_id' => null,
                'to_status_id' => $initialStatus->id,
                'reason' => 'Pendaftaran mandiri melalui Portal Kandidat',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            CandidateConsent::create([
                'candidate_id' => $candidate->id,
                'privacy_policy_version' => 'v1.0-2026',
                'purpose' => 'Pemrosesan data pribadi untuk rekrutmen, verifikasi dokumen, dan penempatan kerja.',
                'consent_method' => 'portal_digital',
                'consented_at' => now(),
                'ip_address' => $ipAddress,
                'recorded_by' => $user->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: 'candidate.registered_portal',
                auditable: $candidate,
                newValues: [
                    'registration_number' => $registrationNumber,
                    'branch_id' => $branch->id,
                    'placement_track_id' => $candidate->placement_track_id,
                ],
                userId: $user->id,
                branchId: $branch->id,
            );

            return $user;
        });
    }
}
