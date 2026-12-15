<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\JobPosition;
use App\Services\DocumentMaskingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalProfileController extends Controller
{
    public function __construct(private readonly DocumentMaskingService $maskingService) {}

    public function edit(Request $request): View
    {
        $candidate = $request->user()->candidate()
            ->with(['educations', 'workExperiences.country', 'languages', 'skills', 'emergencyContacts'])
            ->firstOrFail();

        return view('portal.profile', [
            'candidate' => $candidate,
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
            'positions' => JobPosition::query()->with('department')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'phone_primary' => ['required', 'string', 'max:32'],
            'national_id' => ['nullable', 'string', 'max:40'],
            'preferred_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
        ]);

        $updateData = [
            'full_name' => $validated['full_name'],
            'birth_place' => $validated['birth_place'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone_primary' => $validated['phone_primary'],
            'preferred_position_id' => $validated['preferred_position_id'] ?? null,
        ];

        if (! empty($validated['national_id'])) {
            $updateData['national_id_encrypted'] = $this->maskingService->encrypt($validated['national_id']);
            $updateData['national_id_masked'] = $this->maskingService->mask($validated['national_id']);
        }

        $candidate->update($updateData);

        return back()->with('status', 'Biodata profil Anda berhasil diperbarui.');
    }

    public function storeEducation(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $validated = $request->validate([
            'level' => ['required', 'string', 'max:64'],
            'institution_name' => ['required', 'string', 'max:150'],
            'major' => ['nullable', 'string', 'max:120'],
            'start_year' => ['nullable', 'integer', 'min:1970', 'max:2100'],
            'end_year' => ['nullable', 'integer', 'min:1970', 'max:2100'],
            'gpa_or_grade' => ['nullable', 'string', 'max:20'],
        ]);

        $candidate->educations()->create($validated);

        return back()->with('status', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'industry_type' => ['required', 'in:cruise_ship,hospitality,other'],
            'vessel_or_facility_name' => ['nullable', 'string', 'max:150'],
            'position_title' => ['required', 'string', 'max:120'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'responsibilities' => ['nullable', 'string', 'max:1000'],
        ]);

        $candidate->workExperiences()->create($validated);

        return back()->with('status', 'Pengalaman kerja berhasil ditambahkan.');
    }

    public function storeEmergencyContact(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'relationship' => ['required', 'string', 'max:64'],
            'phone' => ['required', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);

        $candidate->emergencyContacts()->create($validated);

        return back()->with('status', 'Kontak darurat berhasil ditambahkan.');
    }
}
