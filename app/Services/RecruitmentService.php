<?php

namespace App\Services;

use App\Models\AssessmentResult;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\CandidateStageHistory;
use App\Models\CandidateStatus;
use App\Models\Interview;
use App\Models\JobOrder;
use App\Models\PlacementTrack;
use App\Models\RecruitmentStage;
use App\Models\SelectionDecision;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecruitmentService
{
    public function __construct(
        private readonly SequenceNumberService $sequenceService,
        private readonly CandidateWorkflowService $candidateWorkflowService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function createJobOrder(array $data, User $actor): JobOrder
    {
        return DB::transaction(function () use ($data, $actor): JobOrder {
            $track = PlacementTrack::findOrFail($data['placement_track_id']);
            $code = $this->sequenceService->nextJobOrderCode($track->code);

            $jobOrder = JobOrder::create(array_merge($data, [
                'code' => $code,
                'quota_filled' => 0,
                'created_by' => $actor->id,
            ]));

            $this->auditLogService->record(
                event: 'recruitment.job_order_created',
                auditable: $jobOrder,
                newValues: ['code' => $code, 'title' => $jobOrder->title, 'employer_id' => $jobOrder->employer_id],
                userId: $actor->id,
                branchId: $jobOrder->branch_id ?? $actor->branch_id,
            );

            return $jobOrder;
        });
    }

    public function applyCandidate(Candidate $candidate, JobOrder $jobOrder, User $actor): CandidateApplication
    {
        if ($jobOrder->status !== 'open') {
            throw ValidationException::withMessages([
                'job_order_id' => 'Lowongan tidak sedang dibuka untuk pendaftaran.',
            ]);
        }

        if (CandidateApplication::where('candidate_id', $candidate->id)->where('job_order_id', $jobOrder->id)->exists()) {
            throw ValidationException::withMessages([
                'job_order_id' => 'Kandidat sudah terdaftar pada lowongan ini.',
            ]);
        }

        return DB::transaction(function () use ($candidate, $jobOrder, $actor): CandidateApplication {
            $initialStage = RecruitmentStage::query()->where('code', 'application_received')->firstOrFail();

            $application = CandidateApplication::create([
                'candidate_id' => $candidate->id,
                'job_order_id' => $jobOrder->id,
                'branch_id' => $candidate->branch_id,
                'current_stage_id' => $initialStage->id,
                'status' => 'applied',
                'applied_at' => now(),
                'applied_by' => $actor->id,
            ]);

            CandidateStageHistory::create([
                'candidate_application_id' => $application->id,
                'from_stage_id' => null,
                'to_stage_id' => $initialStage->id,
                'from_status' => null,
                'to_status' => 'applied',
                'notes' => "Pendaftaran ke lowongan {$jobOrder->code}",
                'changed_by' => $actor->id,
                'created_at' => now(),
            ]);

            $inRecruitmentStatus = CandidateStatus::query()->where('code', 'in_recruitment')->first();
            $currentCode = $candidate->status?->code;
            if ($inRecruitmentStatus && in_array($currentCode, ['registered', 'verified'], true)) {
                $this->candidateWorkflowService->transitionStatus(
                    candidate: $candidate,
                    toStatusId: $inRecruitmentStatus->id,
                    reason: "Masuk proses seleksi lowongan {$jobOrder->code}",
                    actor: $actor,
                );
            }

            $this->auditLogService->record(
                event: 'recruitment.application_created',
                auditable: $application,
                newValues: ['candidate_id' => $candidate->id, 'job_order_id' => $jobOrder->id],
                userId: $actor->id,
                branchId: $candidate->branch_id,
            );

            return $application;
        });
    }

    public function advanceStage(CandidateApplication $application, int $toStageId, string $toStatus, ?string $notes, User $actor): CandidateApplication
    {
        return DB::transaction(function () use ($application, $toStageId, $toStatus, $notes, $actor): CandidateApplication {
            $fromStageId = $application->current_stage_id;
            $fromStatus = $application->status;

            $application->update([
                'current_stage_id' => $toStageId,
                'status' => $toStatus,
                'status_reason' => $notes,
            ]);

            CandidateStageHistory::create([
                'candidate_application_id' => $application->id,
                'from_stage_id' => $fromStageId,
                'to_stage_id' => $toStageId,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'notes' => $notes,
                'changed_by' => $actor->id,
                'created_at' => now(),
            ]);

            $this->auditLogService->record(
                event: 'recruitment.stage_advanced',
                auditable: $application,
                oldValues: ['stage_id' => $fromStageId, 'status' => $fromStatus],
                newValues: ['stage_id' => $toStageId, 'status' => $toStatus],
                userId: $actor->id,
                branchId: $application->branch_id,
            );

            return $application->refresh();
        });
    }

    public function scheduleInterview(CandidateApplication $application, array $data, User $actor): Interview
    {
        return DB::transaction(function () use ($application, $data, $actor): Interview {
            $interview = Interview::create(array_merge($data, [
                'candidate_application_id' => $application->id,
                'status' => 'scheduled',
                'created_by' => $actor->id,
            ]));

            $targetStageCode = $data['interview_type'] === 'employer' ? 'employer_interview' : 'internal_interview';
            $stageId = RecruitmentStage::query()->where('code', $targetStageCode)->value('id') ?? $application->current_stage_id;

            $this->advanceStage(
                application: $application,
                toStageId: $stageId,
                toStatus: 'interview_scheduled',
                notes: "Jadwal interview ({$data['interview_type']}) pada {$data['scheduled_at']}",
                actor: $actor,
            );

            return $interview;
        });
    }

    public function recordAssessment(CandidateApplication $application, array $data, User $actor): AssessmentResult
    {
        return DB::transaction(function () use ($application, $data, $actor): AssessmentResult {
            $assessment = AssessmentResult::create(array_merge($data, [
                'candidate_application_id' => $application->id,
                'evaluated_by' => $actor->id,
                'evaluated_at' => now(),
                'created_at' => now(),
            ]));

            $stageId = RecruitmentStage::query()->where('code', 'language_competency_test')->value('id') ?? $application->current_stage_id;

            $this->advanceStage(
                application: $application,
                toStageId: $stageId,
                toStatus: 'assessed',
                notes: "Hasil assessment ({$data['assessment_type']}): {$data['result']}",
                actor: $actor,
            );

            return $assessment;
        });
    }

    public function recordSelectionDecision(CandidateApplication $application, string $decision, string $reason, User $actor): SelectionDecision
    {
        return DB::transaction(function () use ($application, $decision, $reason, $actor): SelectionDecision {
            $record = SelectionDecision::create([
                'candidate_application_id' => $application->id,
                'decision' => $decision,
                'reason' => $reason,
                'decided_by' => $actor->id,
                'decided_at' => now(),
                'created_at' => now(),
            ]);

            $finalStageId = RecruitmentStage::query()->where('code', 'final_selection')->value('id') ?? $application->current_stage_id;

            $newAppStatus = match ($decision) {
                'passed' => 'offered',
                'waitlisted' => 'shortlisted',
                default => 'rejected',
            };

            $this->advanceStage(
                application: $application,
                toStageId: $finalStageId,
                toStatus: $newAppStatus,
                notes: "Keputusan seleksi: {$decision} — {$reason}",
                actor: $actor,
            );

            if ($decision === 'passed') {
                $selectedStatus = CandidateStatus::query()->where('code', 'selected')->first();
                if ($selectedStatus) {
                    $this->candidateWorkflowService->transitionStatus(
                        candidate: $application->candidate,
                        toStatusId: $selectedStatus->id,
                        reason: "Lolos seleksi lowongan {$application->jobOrder->code}",
                        actor: $actor,
                    );
                }
            }

            $this->auditLogService->record(
                event: "recruitment.decision_{$decision}",
                auditable: $application,
                newValues: ['decision' => $decision, 'reason' => $reason],
                userId: $actor->id,
                branchId: $application->branch_id,
            );

            return $record;
        });
    }
}
