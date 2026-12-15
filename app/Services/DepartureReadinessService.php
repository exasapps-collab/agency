<?php

namespace App\Services;

use App\Models\ApprovalHistory;
use App\Models\ApprovalRequest;
use App\Models\CandidateApplication;
use App\Models\CandidateStatus;
use App\Models\Departure;
use App\Models\DocumentRequirementRule;
use App\Models\Placement;
use App\Models\PlacementContract;
use App\Models\PreDepartureChecklist;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepartureReadinessService
{
    public function __construct(
        private readonly SequenceNumberService $sequenceService,
        private readonly CandidateWorkflowService $candidateWorkflowService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function createPlacementFromApplication(CandidateApplication $application, User $actor): Placement
    {
        return DB::transaction(function () use ($application, $actor): Placement {
            $application->loadMissing(['candidate', 'jobOrder.placementTrack']);
            $jobOrder = $application->jobOrder;

            $placement = Placement::create([
                'candidate_id' => $application->candidate_id,
                'candidate_application_id' => $application->id,
                'branch_id' => $application->branch_id,
                'placement_track_id' => $jobOrder->placement_track_id,
                'employer_id' => $jobOrder->employer_id,
                'agency_partner_id' => $jobOrder->agency_partner_id,
                'job_position_id' => $jobOrder->job_position_id,
                'country_id' => $jobOrder->country_id,
                'status' => 'offered',
                'pic_user_id' => $actor->id,
            ]);

            $checklist = PreDepartureChecklist::create([
                'placement_id' => $placement->id,
                'placement_track_id' => $jobOrder->placement_track_id,
                'readiness_status' => 'incomplete',
            ]);

            // Track-specific pre-departure checklists (Cruise Ship vs Hospitality)
            $defaultItems = $jobOrder->placementTrack->code === 'cruise_ship'
                ? [
                    ['item_code' => 'CS_STCW', 'item_name' => 'Verifikasi sertifikat STCW / keselamatan maritim aktif', 'is_mandatory' => true],
                    ['item_code' => 'CS_MED', 'item_name' => 'Medical clearance maritim berlaku saat joining date', 'is_mandatory' => true],
                    ['item_code' => 'CS_SEAMAN', 'item_name' => 'Buku pelaut (Seafarer Book) & paspor valid', 'is_mandatory' => true],
                    ['item_code' => 'CS_VISA', 'item_name' => 'Visa kru / transit & Letter of Guarantee (LOG) siap', 'is_mandatory' => true],
                    ['item_code' => 'CS_JOINING', 'item_name' => 'Tiket & itinerary menuju Port of Embarkation terkonfirmasi', 'is_mandatory' => true],
                ]
                : [
                    ['item_code' => 'HP_VISA', 'item_name' => 'Visa kerja / izin tinggal negara tujuan terbit', 'is_mandatory' => true],
                    ['item_code' => 'HP_MED', 'item_name' => 'Hasil medical check-up sesuai aturan negara tujuan valid', 'is_mandatory' => true],
                    ['item_code' => 'HP_CONTRACT', 'item_name' => 'Salinan kontrak kerja ditandatangani kedua pihak', 'is_mandatory' => true],
                    ['item_code' => 'HP_ARRIVAL', 'item_name' => 'Detail penjemputan bandara & akomodasi awal terkonfirmasi', 'is_mandatory' => true],
                    ['item_code' => 'HP_ORIENT', 'item_name' => 'Orientasi budaya kerja & aturan negara tujuan selesai', 'is_mandatory' => true],
                ];

            foreach ($defaultItems as $item) {
                $checklist->items()->create($item);
            }

            $application->update(['status' => 'accepted']);

            $docProcStatus = CandidateStatus::where('code', 'document_processing')->first();
            if ($docProcStatus) {
                $this->candidateWorkflowService->transitionStatus(
                    candidate: $application->candidate,
                    toStatusId: $docProcStatus->id,
                    reason: "Penempatan dibuat untuk {$jobOrder->code}",
                    actor: $actor,
                );
            }

            $this->auditLogService->record(
                event: 'placement.created',
                auditable: $placement,
                newValues: ['candidate_id' => $placement->candidate_id, 'track_id' => $placement->placement_track_id],
                userId: $actor->id,
                branchId: $placement->branch_id,
            );

            return $placement;
        });
    }

    public function createContract(Placement $placement, array $data, User $actor): PlacementContract
    {
        return DB::transaction(function () use ($placement, $data, $actor): PlacementContract {
            $placement->loadMissing('placementTrack');
            $contractNumber = $this->sequenceService->nextContractNumber($placement->placementTrack->code);
            $nextVersion = ((int) $placement->contracts()->max('version_number')) + 1;

            $contract = PlacementContract::create(array_merge($data, [
                'placement_id' => $placement->id,
                'contract_number' => $contractNumber,
                'version_number' => $nextVersion,
                'created_by' => $actor->id,
            ]));

            if ($contract->status === 'signed') {
                $placement->update(['status' => 'contract_signed']);
            }

            $this->auditLogService->record(
                event: 'contract.created',
                auditable: $contract,
                newValues: ['contract_number' => $contractNumber, 'status' => $contract->status],
                userId: $actor->id,
                branchId: $placement->branch_id,
            );

            return $contract;
        });
    }

    /**
     * Evaluate all mandatory prerequisites before a candidate can become Ready to Depart.
     *
     * @return array{is_ready: bool, blockers: list<string>}
     */
    public function evaluateReadiness(Placement $placement): array
    {
        $placement->loadMissing([
            'contracts',
            'preDepartureChecklist.items',
            'candidate.documents.documentType',
        ]);

        $blockers = [];

        // 1. Signed contract required
        $hasSignedContract = $placement->contracts->contains('status', 'signed');
        if (! $hasSignedContract) {
            $blockers[] = 'Kontrak kerja belum berstatus ditandatangani (signed).';
        }

        // 2. Checklist & Pre-departure briefing
        $checklist = $placement->preDepartureChecklist;
        if (! $checklist) {
            $blockers[] = 'Checklist pra-keberangkatan belum dibuat.';
        } else {
            if (! $checklist->briefing_completed_at) {
                $blockers[] = 'Pre-departure briefing belum ditandai selesai.';
            }

            $incompleteItems = $checklist->items
                ->where('is_mandatory', true)
                ->where('is_completed', false);

            foreach ($incompleteItems as $item) {
                $blockers[] = "Checklist wajib belum selesai: {$item->item_name}.";
            }
        }

        // 3. Mandatory documents per track/position/country must be verified & not expired
        $rules = DocumentRequirementRule::query()
            ->with('documentType')
            ->where('placement_track_id', $placement->placement_track_id)
            ->where('is_mandatory', true)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('job_position_id')->orWhere('job_position_id', $placement->job_position_id))
            ->where(fn ($q) => $q->whereNull('country_id')->orWhere('country_id', $placement->country_id))
            ->get();

        foreach ($rules as $rule) {
            $doc = $placement->candidate->documents->firstWhere('document_type_id', $rule->document_type_id);
            $docName = $rule->documentType?->name ?? 'Dokumen Wajib';

            if (! $doc || $doc->verification_status !== 'verified') {
                $blockers[] = "Dokumen wajib belum terverifikasi: {$docName}.";
            } elseif ($doc->expiry_date && $doc->expiry_date->isPast()) {
                $blockers[] = "Dokumen wajib sudah kedaluwarsa: {$docName}.";
            }
        }

        return [
            'is_ready' => count($blockers) === 0,
            'blockers' => $blockers,
        ];
    }

    public function markReadyToDepart(Placement $placement, array $departureData, User $actor, bool $isApprovedOverride = false): Departure
    {
        if (! $isApprovedOverride) {
            $eval = $this->evaluateReadiness($placement);
            if (! $eval['is_ready']) {
                throw ValidationException::withMessages([
                    'readiness' => 'Kandidat belum dapat dinyatakan Ready to Depart: '.implode(' ', $eval['blockers']),
                ]);
            }
        }

        return DB::transaction(function () use ($placement, $departureData, $actor, $isApprovedOverride): Departure {
            $placement->loadMissing(['branch', 'candidate', 'preDepartureChecklist']);

            $checklist = $placement->preDepartureChecklist;
            if ($checklist) {
                $checklist->update([
                    'readiness_status' => $isApprovedOverride ? 'overridden' : 'approved',
                    'approved_by' => $actor->id,
                    'approved_at' => now(),
                ]);
            }

            $departureNumber = $this->sequenceService->nextDepartureNumber($placement->branch->code);

            $departure = Departure::create([
                'placement_id' => $placement->id,
                'branch_id' => $placement->branch_id,
                'departure_number' => $departureNumber,
                'status' => 'ready_to_depart',
                'scheduled_departure_at' => $departureData['scheduled_departure_at'] ?? null,
                'origin_port_or_airport' => $departureData['origin_port_or_airport'] ?? null,
                'destination_port_or_airport' => $departureData['destination_port_or_airport'] ?? null,
                'pic_user_id' => $actor->id,
                'created_by' => $actor->id,
            ]);

            $placement->update(['status' => 'pre_departure']);

            $readyStatus = CandidateStatus::where('code', 'ready_to_depart')->first();
            if ($readyStatus) {
                $this->candidateWorkflowService->transitionStatus(
                    candidate: $placement->candidate,
                    toStatusId: $readyStatus->id,
                    reason: $isApprovedOverride
                        ? "Ready to Depart melalui Override Manager ({$departureNumber})"
                        : "Prasyarat keberangkatan terpenuhi ({$departureNumber})",
                    actor: $actor,
                );
            }

            $this->auditLogService->record(
                event: $isApprovedOverride ? 'departure.ready_via_override' : 'departure.ready_approved',
                auditable: $departure,
                newValues: ['departure_number' => $departureNumber, 'overridden' => $isApprovedOverride],
                userId: $actor->id,
                branchId: $placement->branch_id,
            );

            return $departure;
        });
    }

    public function requestOverride(Placement $placement, string $reason, User $actor): ApprovalRequest
    {
        return DB::transaction(function () use ($placement, $reason, $actor): ApprovalRequest {
            $approval = ApprovalRequest::create([
                'branch_id' => $placement->branch_id,
                'request_type' => 'departure_override',
                'approvable_type' => Placement::class,
                'approvable_id' => $placement->id,
                'requested_by' => $actor->id,
                'reason' => $reason,
                'status' => 'pending',
            ]);

            ApprovalHistory::create([
                'approval_request_id' => $approval->id,
                'action' => 'submitted',
                'notes' => $reason,
                'acted_by' => $actor->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: 'departure.override_requested',
                auditable: $approval,
                newValues: ['placement_id' => $placement->id, 'reason' => $reason],
                userId: $actor->id,
                branchId: $placement->branch_id,
            );

            return $approval;
        });
    }

    public function decideOverride(ApprovalRequest $approval, string $decision, ?string $notes, User $manager): ApprovalRequest
    {
        if ($approval->status !== 'pending') {
            throw ValidationException::withMessages(['status' => 'Pengajuan persetujuan ini sudah diproses.']);
        }

        return DB::transaction(function () use ($approval, $decision, $notes, $manager): ApprovalRequest {
            $approval->update(['status' => $decision]);

            ApprovalHistory::create([
                'approval_request_id' => $approval->id,
                'action' => $decision,
                'notes' => $notes,
                'acted_by' => $manager->id,
                'created_at' => now(),
            ]);

            if ($decision === 'approved' && $approval->request_type === 'departure_override') {
                $placement = Placement::findOrFail($approval->approvable_id);
                $this->markReadyToDepart($placement, [], $manager, isApprovedOverride: true);
            }

            $this->auditLogService->record(
                event: "approval.{$decision}",
                auditable: $approval,
                newValues: ['decision' => $decision, 'notes' => $notes],
                userId: $manager->id,
                branchId: $approval->branch_id,
            );

            return $approval->refresh();
        });
    }
}
