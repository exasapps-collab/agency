<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateRequest;
use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateStatus;
use App\Models\Country;
use App\Models\DocumentRequirementRule;
use App\Models\DocumentType;
use App\Models\JobPosition;
use App\Models\PlacementTrack;
use App\Services\CandidateWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function __construct(private readonly CandidateWorkflowService $workflowService) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $candidates = Candidate::query()
            ->with(['branch', 'placementTrack', 'preferredPosition', 'status'])
            ->forUserBranch($user)
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search')->trim().'%';
                $q->where(fn ($sub) => $sub
                    ->where('full_name', 'like', $term)
                    ->orWhere('registration_number', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->when($request->filled('branch_id') && $user->hasGlobalAccess(), fn ($q) => $q->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('track_id'), fn ($q) => $q->where('placement_track_id', $request->integer('track_id')))
            ->when($request->filled('status_id'), fn ($q) => $q->where('status_id', $request->integer('status_id')))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('app.candidates.index', [
            'candidates' => $candidates,
            'branches' => Branch::query()->orderBy('name')->get(),
            'tracks' => PlacementTrack::query()->where('is_active', true)->orderBy('name')->get(),
            'statuses' => CandidateStatus::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('app.candidates.create', [
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
            'tracks' => PlacementTrack::query()->where('is_active', true)->orderBy('name')->get(),
            'positions' => JobPosition::query()->with('department')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreCandidateRequest $request): RedirectResponse
    {
        $candidate = $this->workflowService->registerByStaff(
            data: $request->validated(),
            staff: $request->user(),
            ipAddress: $request->ip(),
        );

        return redirect()->route('app.candidates.show', $candidate)
            ->with('status', "Kandidat {$candidate->full_name} berhasil didaftarkan ({$candidate->registration_number}).");
    }

    public function show(Request $request, Candidate $candidate): View
    {
        Gate::forUser($request->user())->authorize('view', $candidate);

        $candidate->load([
            'branch',
            'nationality',
            'placementTrack',
            'preferredPosition.department',
            'status',
            'consents',
            'educations',
            'workExperiences.country',
            'languages',
            'skills',
            'emergencyContacts',
            'documents.documentType',
            'documents.currentFile',
            'documents.verifier',
            'statusHistories.fromStatus',
            'statusHistories.toStatus',
        ]);

        $notes = collect();
        if ($request->user()->hasPermission('candidates.notes.view')) {
            $notes = $candidate->notes()
                ->with('author')
                ->when(! $request->user()->hasRole(['super_admin', 'manager']), fn ($q) => $q->where('visibility', 'staff_internal'))
                ->get();
        }

        $requiredRules = DocumentRequirementRule::query()
            ->with('documentType')
            ->where('placement_track_id', $candidate->placement_track_id)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('job_position_id')->orWhere('job_position_id', $candidate->preferred_position_id))
            ->get();

        return view('app.candidates.show', [
            'candidate' => $candidate,
            'notes' => $notes,
            'requiredRules' => $requiredRules,
            'documentTypes' => DocumentType::query()->where('is_active', true)->orderBy('name')->get(),
            'statuses' => CandidateStatus::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
            'activeTab' => $request->query('tab', 'profile'),
        ]);
    }

    public function updateStatus(Request $request, Candidate $candidate): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('update', $candidate);

        $validated = $request->validate([
            'status_id' => ['required', 'integer', 'exists:candidate_statuses,id'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        // Prevent direct transition to ready_to_depart or blacklisted without proper gate/approval
        $targetStatus = CandidateStatus::findOrFail($validated['status_id']);
        if (in_array($targetStatus->code, ['ready_to_depart', 'blacklisted'], true)
            && ! $request->user()->hasRole(['super_admin', 'manager'])) {
            return back()->withErrors([
                'status_id' => 'Status Siap Berangkat atau Diblokir memerlukan verifikasi prasyarat / persetujuan Manager.',
            ]);
        }

        $this->workflowService->transitionStatus(
            candidate: $candidate,
            toStatusId: (int) $validated['status_id'],
            reason: $validated['reason'],
            actor: $request->user(),
        );

        return redirect()->route('app.candidates.show', ['candidate' => $candidate, 'tab' => 'history'])
            ->with('status', 'Status kandidat berhasil diperbarui.');
    }

    public function storeNote(Request $request, Candidate $candidate): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('manageNotes', $candidate);

        $validated = $request->validate([
            'note_category' => ['required', 'in:general,screening,sensitive,compliance'],
            'visibility' => ['required', 'in:staff_internal,restricted_manager'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $candidate->notes()->create([
            'note_category' => $validated['note_category'],
            'visibility' => $validated['visibility'],
            'content' => $validated['content'],
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('app.candidates.show', ['candidate' => $candidate, 'tab' => 'notes'])
            ->with('status', 'Catatan internal berhasil disimpan.');
    }
}
