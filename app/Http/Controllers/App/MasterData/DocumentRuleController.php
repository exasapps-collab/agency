<?php

namespace App\Http\Controllers\App\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DocumentRequirementRule;
use App\Models\DocumentType;
use App\Models\JobPosition;
use App\Models\PlacementTrack;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentRuleController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(Request $request): View
    {
        $rules = DocumentRequirementRule::query()
            ->with(['documentType', 'placementTrack', 'jobPosition', 'country'])
            ->when($request->filled('track_id'), fn ($q) => $q->where('placement_track_id', $request->integer('track_id')))
            ->orderBy('placement_track_id')
            ->orderByDesc('is_mandatory')
            ->paginate(20)
            ->withQueryString();

        return view('app.master.document-rules.index', [
            'rules' => $rules,
            'tracks' => PlacementTrack::query()->where('is_active', true)->orderBy('name')->get(),
            'documentTypes' => DocumentType::query()->where('is_active', true)->orderBy('name')->get(),
            'positions' => JobPosition::query()->where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement_track_id' => ['required', 'integer', 'exists:placement_tracks,id'],
            'document_type_id' => ['required', 'integer', 'exists:document_types,id'],
            'job_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'is_mandatory' => ['nullable', 'boolean'],
            'min_validity_days_before_departure' => ['nullable', 'integer', 'min:0', 'max:1825'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $rule = DocumentRequirementRule::create([
            'placement_track_id' => $validated['placement_track_id'],
            'document_type_id' => $validated['document_type_id'],
            'job_position_id' => $validated['job_position_id'] ?? null,
            'country_id' => $validated['country_id'] ?? null,
            'is_mandatory' => $request->boolean('is_mandatory', true),
            'min_validity_days_before_departure' => $validated['min_validity_days_before_departure'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ]);

        $this->auditLogService->record(
            event: 'master.document_rule_created',
            auditable: $rule,
            newValues: $rule->only(['placement_track_id', 'document_type_id', 'is_mandatory']),
        );

        return redirect()->route('app.master.document-rules.index')
            ->with('status', 'Aturan persyaratan dokumen berhasil ditambahkan.');
    }

    public function toggleActive(DocumentRequirementRule $rule): RedirectResponse
    {
        $rule->update(['is_active' => ! $rule->is_active]);

        return back()->with('status', 'Status aturan dokumen berhasil diperbarui.');
    }
}
