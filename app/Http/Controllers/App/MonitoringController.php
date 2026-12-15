<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Placement;
use App\Models\PlacementIssue;
use App\Models\PostPlacementCheckin;
use App\Models\Repatriation;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $canViewConfidential = $user->hasPermission('monitoring.issues.confidential');

        $placements = Placement::query()
            ->with(['candidate.branch', 'employer', 'placementTrack'])
            ->forUserBranch($user)
            ->latest('updated_at')
            ->limit(50)
            ->get();

        $checkins = PostPlacementCheckin::query()
            ->with(['placement.candidate', 'placement.employer'])
            ->whereHas('placement', fn ($q) => $q->forUserBranch($user))
            ->latest('checkin_date')
            ->limit(20)
            ->get();

        $issues = PlacementIssue::query()
            ->with(['placement.candidate', 'placement.employer'])
            ->whereHas('placement', fn ($q) => $q->forUserBranch($user))
            ->when(! $canViewConfidential, fn ($q) => $q->where('is_confidential', false))
            ->latest('reported_date')
            ->paginate(15);

        return view('app.monitoring.index', [
            'placements' => $placements,
            'checkins' => $checkins,
            'issues' => $issues,
            'canViewConfidential' => $canViewConfidential,
        ]);
    }

    public function storeCheckin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement_id' => ['required', 'integer', 'exists:placements,id'],
            'checkin_date' => ['required', 'date'],
            'checkin_type' => ['required', 'in:arrival_confirmation,start_work_confirmation,periodic_checkin,contract_review'],
            'worker_status_summary' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $placement = Placement::with('candidate')->findOrFail($validated['placement_id']);
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        PostPlacementCheckin::create(array_merge($validated, [
            'recorded_by' => $request->user()->id,
            'created_at' => now(),
        ]));

        return back()->with('status', 'Check-in monitoring pasca-penempatan berhasil dicatat.');
    }

    public function storeIssue(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement_id' => ['required', 'integer', 'exists:placements,id'],
            'reported_date' => ['required', 'date'],
            'issue_category' => ['required', 'in:welfare,contract,medical,employer_dispute,immigration,other'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'is_confidential' => ['nullable', 'boolean'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $placement = Placement::with('candidate')->findOrFail($validated['placement_id']);
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $issue = PlacementIssue::create(array_merge($validated, [
            'is_confidential' => $request->boolean('is_confidential', true),
            'status' => 'open',
            'reported_by' => $request->user()->id,
        ]));

        $this->auditLogService->record(
            event: 'monitoring.issue_reported',
            auditable: $issue,
            newValues: ['category' => $issue->issue_category, 'severity' => $issue->severity, 'is_confidential' => $issue->is_confidential],
            branchId: $placement->branch_id,
        );

        return back()->with('status', 'Laporan kendala/keluhan berhasil dicatat.');
    }

    public function storeRepatriation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement_id' => ['required', 'integer', 'exists:placements,id'],
            'repatriation_type' => ['required', 'in:normal_completion,medical,early_termination,emergency,other'],
            'reason' => ['required', 'string', 'max:1000'],
            'departure_date' => ['nullable', 'date'],
            'arrival_date' => ['nullable', 'date'],
        ]);

        $placement = Placement::with('candidate')->findOrFail($validated['placement_id']);
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        Repatriation::create(array_merge($validated, ['handled_by' => $request->user()->id]));
        $placement->update(['status' => 'repatriated', 'actual_end_date' => $validated['arrival_date'] ?? now()->toDateString()]);

        return back()->with('status', 'Data repatriasi / kepulangan berhasil dicatat.');
    }
}
