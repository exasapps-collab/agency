<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\JobOrder;
use App\Models\RecruitmentStage;
use App\Services\RecruitmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(private readonly RecruitmentService $recruitmentService) {}

    public function index(Request $request): View
    {
        $applications = CandidateApplication::query()
            ->with(['candidate.branch', 'jobOrder.employer', 'jobOrder.placementTrack', 'currentStage'])
            ->forUserBranch($request->user())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('applied_at')
            ->paginate(20)
            ->withQueryString();

        return view('app.applications.index', [
            'applications' => $applications,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'job_order_id' => ['required', 'integer', 'exists:job_orders,id'],
        ]);

        $candidate = Candidate::findOrFail($validated['candidate_id']);
        Gate::forUser($request->user())->authorize('view', $candidate);

        $jobOrder = JobOrder::findOrFail($validated['job_order_id']);

        $application = $this->recruitmentService->applyCandidate($candidate, $jobOrder, $request->user());

        return redirect()->route('app.applications.show', $application)
            ->with('status', 'Kandidat berhasil didaftarkan ke lowongan.');
    }

    public function show(Request $request, CandidateApplication $application): View
    {
        $application->load([
            'candidate.branch', 'jobOrder.employer', 'jobOrder.placementTrack', 'jobOrder.jobPosition',
            'currentStage', 'stageHistories.fromStage', 'stageHistories.toStage', 'stageHistories.actor',
            'interviews', 'assessments', 'selectionDecisions.decider',
        ]);

        Gate::forUser($request->user())->authorize('view', $application->candidate);

        return view('app.applications.show', [
            'application' => $application,
            'stages' => RecruitmentStage::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function advanceStage(Request $request, CandidateApplication $application): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $application->candidate);

        $validated = $request->validate([
            'to_stage_id' => ['required', 'integer', 'exists:recruitment_stages,id'],
            'to_status' => ['required', 'in:applied,screening,interview_scheduled,assessed,shortlisted,offered,accepted,rejected,withdrawn'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->recruitmentService->advanceStage(
            application: $application,
            toStageId: (int) $validated['to_stage_id'],
            toStatus: $validated['to_status'],
            notes: $validated['notes'] ?? null,
            actor: $request->user(),
        );

        return back()->with('status', 'Tahap seleksi aplikasi berhasil diperbarui.');
    }

    public function scheduleInterview(Request $request, CandidateApplication $application): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $application->candidate);

        $validated = $request->validate([
            'interview_type' => ['required', 'in:internal,employer,partner,technical'],
            'scheduled_at' => ['required', 'date'],
            'location_or_link' => ['nullable', 'string', 'max:255'],
            'interviewer_name' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->recruitmentService->scheduleInterview($application, $validated, $request->user());

        return back()->with('status', 'Jadwal interview berhasil ditambahkan.');
    }

    public function recordAssessment(Request $request, CandidateApplication $application): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $application->candidate);

        $validated = $request->validate([
            'assessment_type' => ['required', 'in:language,competency,medical_pre_screen,psychotest,other'],
            'score' => ['nullable', 'numeric', 'min:0'],
            'max_score' => ['nullable', 'numeric', 'min:1'],
            'result' => ['required', 'in:pass,fail,conditional'],
            'evaluator_name' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->recruitmentService->recordAssessment($application, $validated, $request->user());

        return back()->with('status', 'Hasil assessment berhasil dicatat.');
    }

    public function recordDecision(Request $request, CandidateApplication $application): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $application->candidate);

        $validated = $request->validate([
            'decision' => ['required', 'in:passed,waitlisted,rejected'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->recruitmentService->recordSelectionDecision(
            application: $application,
            decision: $validated['decision'],
            reason: $validated['reason'],
            actor: $request->user(),
        );

        return back()->with('status', 'Keputusan seleksi berhasil disimpan.');
    }
}
