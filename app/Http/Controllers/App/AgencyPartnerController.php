<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AgencyPartner;
use App\Models\Country;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyPartnerController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(): View
    {
        $partners = AgencyPartner::query()
            ->with('country')
            ->orderBy('name')
            ->paginate(15);

        return view('app.partners.index', [
            'partners' => $partners,
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:agency_partners,code'],
            'name' => ['required', 'string', 'max:150'],
            'partner_type' => ['required', 'in:manning_agency,recruiting_partner,training_partner,other'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'contact_person_name' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'source_info' => ['nullable', 'string', 'max:255'],
        ]);

        $partner = AgencyPartner::create(array_merge($validated, [
            'code' => strtoupper($validated['code']),
            'verification_status' => 'unverified',
            'is_active' => true,
        ]));

        $this->auditLogService->record(
            event: 'partner.created',
            auditable: $partner,
            newValues: $partner->only(['code', 'name', 'partner_type']),
        );

        return back()->with('status', 'Agency partner berhasil ditambahkan (menunggu verifikasi).');
    }

    public function verify(Request $request, AgencyPartner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:verified,pending,suspended'],
        ]);

        $partner->update([
            'verification_status' => $validated['verification_status'],
            'verified_by' => $validated['verification_status'] === 'verified' ? $request->user()->id : null,
            'verified_at' => $validated['verification_status'] === 'verified' ? now() : null,
        ]);

        return back()->with('status', 'Status verifikasi partner diperbarui.');
    }
}
