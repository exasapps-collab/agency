<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Employer;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(Request $request): View
    {
        $employers = Employer::query()
            ->with(['country'])
            ->withCount(['cruiseShips', 'hospitalityFacilities', 'jobOrders'])
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search')->trim().'%'))
            ->when($request->filled('verification_status'), fn ($q) => $q->where('verification_status', $request->string('verification_status')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('app.employers.index', [
            'employers' => $employers,
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:employers,code'],
            'name' => ['required', 'string', 'max:150'],
            'employer_type' => ['required', 'in:cruise_line,hotel,resort,restaurant,hospitality_group,other'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'contact_person_name' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'agreement_start_date' => ['nullable', 'date'],
            'agreement_end_date' => ['nullable', 'date', 'after_or_equal:agreement_start_date'],
            'source_info' => ['nullable', 'string', 'max:255'],
        ]);

        // Always starts as unverified until explicitly verified by Manager/Super Admin
        $employer = Employer::create(array_merge($validated, [
            'code' => strtoupper($validated['code']),
            'verification_status' => 'unverified',
            'is_active' => true,
        ]));

        $this->auditLogService->record(
            event: 'employer.created',
            auditable: $employer,
            newValues: $employer->only(['code', 'name', 'employer_type', 'verification_status']),
        );

        return redirect()->route('app.employers.index')
            ->with('status', "Employer {$employer->name} berhasil ditambahkan (menunggu verifikasi).");
    }

    public function verify(Request $request, Employer $employer): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:verified,pending,suspended'],
        ]);

        $old = $employer->verification_status;
        $employer->update([
            'verification_status' => $validated['verification_status'],
            'verified_by' => $validated['verification_status'] === 'verified' ? $request->user()->id : null,
            'verified_at' => $validated['verification_status'] === 'verified' ? now() : null,
        ]);

        $this->auditLogService->record(
            event: 'employer.verification_updated',
            auditable: $employer,
            oldValues: ['verification_status' => $old],
            newValues: ['verification_status' => $employer->verification_status],
        );

        return back()->with('status', 'Status verifikasi employer berhasil diperbarui.');
    }

    public function storeShip(Request $request, Employer $employer): RedirectResponse
    {
        $validated = $request->validate([
            'ship_name' => ['required', 'string', 'max:150'],
            'imo_number' => ['nullable', 'string', 'max:20', 'unique:cruise_ships,imo_number'],
            'flag_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'capacity_crew' => ['nullable', 'integer', 'min:1'],
        ]);

        $employer->cruiseShips()->create(array_merge($validated, ['is_active' => true]));

        return back()->with('status', 'Data kapal berhasil ditambahkan.');
    }

    public function storeFacility(Request $request, Employer $employer): RedirectResponse
    {
        $validated = $request->validate([
            'facility_name' => ['required', 'string', 'max:150'],
            'facility_type' => ['required', 'in:hotel,resort,restaurant,villa,spa,other'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $employer->hospitalityFacilities()->create(array_merge($validated, ['is_active' => true]));

        return back()->with('status', 'Data fasilitas hospitality berhasil ditambahkan.');
    }
}
