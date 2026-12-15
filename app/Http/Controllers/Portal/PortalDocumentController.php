<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\UploadDocumentRequest;
use App\Models\DocumentRequirementRule;
use App\Models\DocumentType;
use App\Services\DocumentVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalDocumentController extends Controller
{
    public function __construct(private readonly DocumentVerificationService $verificationService) {}

    public function index(Request $request): View
    {
        $candidate = $request->user()->candidate()
            ->with(['placementTrack', 'documents.documentType', 'documents.currentFile'])
            ->firstOrFail();

        $requiredRules = DocumentRequirementRule::query()
            ->with('documentType')
            ->where('placement_track_id', $candidate->placement_track_id)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('job_position_id')->orWhere('job_position_id', $candidate->preferred_position_id))
            ->get();

        return view('portal.documents', [
            'candidate' => $candidate,
            'requiredRules' => $requiredRules,
            'documentTypes' => DocumentType::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(UploadDocumentRequest $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $this->verificationService->upload(
            candidate: $candidate,
            data: $request->validated(),
            file: $request->file('file'),
            actor: $request->user(),
        );

        return redirect()->route('portal.documents.index')
            ->with('status', 'Dokumen berhasil diunggah dan sedang menunggu verifikasi Document Officer.');
    }
}
