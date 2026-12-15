<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CandidateApplication;
use App\Models\CruiseShip;
use App\Models\Currency;
use App\Models\HospitalityFacility;
use App\Models\Placement;
use App\Models\PlacementContract;
use App\Models\PlacementTrack;
use App\Models\PreDepartureChecklistItem;
use App\Services\DepartureReadinessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PlacementController extends Controller
{
    public function __construct(private readonly DepartureReadinessService $readinessService) {}

    public function index(Request $request): View
    {
        $placements = Placement::query()
            ->with(['candidate.branch', 'placementTrack', 'employer', 'jobPosition', 'country', 'preDepartureChecklist'])
            ->forUserBranch($request->user())
            ->when($request->filled('track'), fn ($q) => $q->whereHas('placementTrack', fn ($t) => $t->where('code', $request->string('track'))))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $passedApplications = CandidateApplication::query()
            ->with(['candidate', 'jobOrder.employer', 'jobOrder.placementTrack'])
            ->forUserBranch($request->user())
            ->where('status', 'offered')
            ->latest('updated_at')
            ->limit(50)
            ->get();

        return view('app.placements.index', [
            'placements' => $placements,
            'passedApplications' => $passedApplications,
            'tracks' => PlacementTrack::where('is_active', true)->get(),
        ]);
    }

    public function storeFromApplication(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_application_id' => ['required', 'integer', 'exists:candidate_applications,id'],
        ]);

        $application = CandidateApplication::with('candidate')->findOrFail($validated['candidate_application_id']);
        Gate::forUser($request->user())->authorize('view', $application->candidate);

        $placement = $this->readinessService->createPlacementFromApplication($application, $request->user());

        return redirect()->route('app.placements.show', $placement)
            ->with('status', 'Penempatan dan checklist pra-keberangkatan khusus jalur berhasil dibuat.');
    }

    public function show(Request $request, Placement $placement): View
    {
        $placement->load([
            'candidate.branch', 'placementTrack', 'employer', 'jobPosition', 'country',
            'cruiseAssignment.cruiseShip', 'hospitalityAssignment.facility',
            'contracts.currency', 'preDepartureChecklist.items', 'departures.travelDetails',
        ]);

        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $readiness = $this->readinessService->evaluateReadiness($placement);

        return view('app.placements.show', [
            'placement' => $placement,
            'readiness' => $readiness,
            'currencies' => Currency::where('is_active', true)->get(),
            'ships' => CruiseShip::where('employer_id', $placement->employer_id)->where('is_active', true)->get(),
            'facilities' => HospitalityFacility::where('employer_id', $placement->employer_id)->where('is_active', true)->get(),
        ]);
    }

    public function saveTrackAssignment(Request $request, Placement $placement): RedirectResponse
    {
        $placement->loadMissing(['candidate', 'placementTrack']);
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        if ($placement->placementTrack->code === 'cruise_ship') {
            $validated = $request->validate([
                'cruise_ship_id' => ['required', 'integer', 'exists:cruise_ships,id'],
                'joining_date' => ['nullable', 'date'],
                'port_of_embarkation' => ['nullable', 'string', 'max:120'],
                'joining_itinerary' => ['nullable', 'string', 'max:1000'],
                'rotation_number' => ['nullable', 'integer', 'min:1'],
            ]);

            $placement->cruiseAssignment()->updateOrCreate(
                ['placement_id' => $placement->id],
                $validated
            );
        } else {
            $validated = $request->validate([
                'hospitality_facility_id' => ['required', 'integer', 'exists:hospitality_facilities,id'],
                'work_city' => ['nullable', 'string', 'max:100'],
                'work_address' => ['nullable', 'string', 'max:500'],
                'expected_start_date' => ['nullable', 'date'],
                'accommodation_provided' => ['nullable', 'boolean'],
                'arrival_pickup_notes' => ['nullable', 'string', 'max:500'],
            ]);

            $placement->hospitalityAssignment()->updateOrCreate(
                ['placement_id' => $placement->id],
                array_merge($validated, ['accommodation_provided' => $request->boolean('accommodation_provided')])
            );
        }

        return back()->with('status', 'Detail penempatan jalur berhasil disimpan.');
    }

    public function storeContract(Request $request, Placement $placement): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $validated = $request->validate([
            'salary_amount' => ['required', 'numeric', 'min:0'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'duration_months' => ['nullable', 'integer', 'min:1', 'max:60'],
            'key_terms' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:draft,offered,signed'],
        ]);

        if ($validated['status'] === 'signed') {
            $validated['candidate_signed_at'] = now();
            $validated['employer_signed_at'] = now();
        }

        $this->readinessService->createContract($placement, $validated, $request->user());

        return back()->with('status', 'Kontrak kerja berhasil diterbitkan.');
    }

    public function signContract(Request $request, PlacementContract $contract): RedirectResponse
    {
        $contract->loadMissing('placement.candidate');
        Gate::forUser($request->user())->authorize('view', $contract->placement->candidate);

        $contract->update([
            'status' => 'signed',
            'candidate_signed_at' => now(),
            'employer_signed_at' => now(),
        ]);
        $contract->placement->update(['status' => 'contract_signed']);

        return back()->with('status', 'Kontrak kerja telah ditandai ditandatangani.');
    }

    public function toggleChecklistItem(Request $request, PreDepartureChecklistItem $item): RedirectResponse
    {
        $item->loadMissing('checklist.placement.candidate');
        Gate::forUser($request->user())->authorize('view', $item->checklist->placement->candidate);

        $newState = ! $item->is_completed;
        $item->update([
            'is_completed' => $newState,
            'completed_by' => $newState ? $request->user()->id : null,
            'completed_at' => $newState ? now() : null,
        ]);

        return back()->with('status', 'Item checklist pra-keberangkatan diperbarui.');
    }

    public function completeBriefing(Request $request, Placement $placement): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $placement->preDepartureChecklist?->update([
            'briefing_completed_at' => now(),
            'briefing_officer_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Pre-departure briefing ditandai selesai.');
    }

    public function markReadyToDepart(Request $request, Placement $placement): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $validated = $request->validate([
            'scheduled_departure_at' => ['nullable', 'date'],
            'origin_port_or_airport' => ['nullable', 'string', 'max:120'],
            'destination_port_or_airport' => ['nullable', 'string', 'max:120'],
        ]);

        $departure = $this->readinessService->markReadyToDepart($placement, $validated, $request->user());

        return back()->with('status', "Kandidat dinyatakan Ready to Depart ({$departure->departure_number}).");
    }

    public function requestOverride(Request $request, Placement $placement): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('view', $placement->candidate);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $this->readinessService->requestOverride($placement, $validated['reason'], $request->user());

        return back()->with('status', 'Pengajuan override kesiapan keberangkatan telah dikirim ke Manager.');
    }
}
