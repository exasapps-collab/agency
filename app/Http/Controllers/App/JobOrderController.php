<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AgencyPartner;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Department;
use App\Models\Employer;
use App\Models\JobOrder;
use App\Models\JobPosition;
use App\Models\PlacementTrack;
use App\Services\RecruitmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobOrderController extends Controller
{
    public function __construct(private readonly RecruitmentService $recruitmentService) {}

    public function index(Request $request): View
    {
        $jobOrders = JobOrder::query()
            ->with(['employer', 'placementTrack', 'country', 'jobPosition', 'currency'])
            ->withCount('applications')
            ->when($request->filled('track_id'), fn ($q) => $q->where('placement_track_id', $request->integer('track_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('app.job-orders.index', [
            'jobOrders' => $jobOrders,
            'tracks' => PlacementTrack::query()->where('is_active', true)->get(),
        ]);
    }

    public function create(): View
    {
        return view('app.job-orders.create', [
            'tracks' => PlacementTrack::query()->where('is_active', true)->get(),
            'employers' => Employer::query()->where('is_active', true)->orderBy('name')->get(),
            'partners' => AgencyPartner::query()->where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
            'departments' => Department::query()->with('placementTrack')->where('is_active', true)->orderBy('name')->get(),
            'positions' => JobPosition::query()->with('department')->where('is_active', true)->orderBy('name')->get(),
            'currencies' => Currency::query()->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement_track_id' => ['required', 'integer', 'exists:placement_tracks,id'],
            'employer_id' => ['required', 'integer', 'exists:employers,id'],
            'agency_partner_id' => ['nullable', 'integer', 'exists:agency_partners,id'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'job_position_id' => ['required', 'integer', 'exists:job_positions,id'],
            'title' => ['required', 'string', 'max:160'],
            'quota_needed' => ['required', 'integer', 'min:1'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'gte:salary_min'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'contract_duration_months' => ['nullable', 'integer', 'min:1', 'max:60'],
            'application_deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,open,paused,closed'],
        ]);

        $jobOrder = $this->recruitmentService->createJobOrder($validated, $request->user());

        return redirect()->route('app.job-orders.show', $jobOrder)
            ->with('status', "Lowongan {$jobOrder->code} berhasil dibuat.");
    }

    public function show(Request $request, JobOrder $jobOrder): View
    {
        $jobOrder->load([
            'employer', 'agencyPartner', 'placementTrack', 'country', 'department', 'jobPosition', 'currency',
            'requirements',
            'applications' => fn ($q) => $q->forUserBranch($request->user())->with(['candidate.branch', 'currentStage']),
        ]);

        $availableCandidates = Candidate::query()
            ->forUserBranch($request->user())
            ->where('placement_track_id', $jobOrder->placement_track_id)
            ->whereDoesntHave('applications', fn ($q) => $q->where('job_order_id', $jobOrder->id))
            ->orderBy('full_name')
            ->limit(100)
            ->get();

        return view('app.job-orders.show', [
            'jobOrder' => $jobOrder,
            'availableCandidates' => $availableCandidates,
        ]);
    }

    public function storeRequirement(Request $request, JobOrder $jobOrder): RedirectResponse
    {
        $validated = $request->validate([
            'requirement_type' => ['required', 'in:education,experience,language,skill,certification,other'],
            'description' => ['required', 'string', 'max:255'],
            'is_mandatory' => ['nullable', 'boolean'],
        ]);

        $jobOrder->requirements()->create([
            'requirement_type' => $validated['requirement_type'],
            'description' => $validated['description'],
            'is_mandatory' => $request->boolean('is_mandatory', true),
        ]);

        return back()->with('status', 'Persyaratan lowongan berhasil ditambahkan.');
    }
}
