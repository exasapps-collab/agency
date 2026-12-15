<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\ReviewDocumentRequest;
use App\Http\Requests\Document\UploadDocumentRequest;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Services\DocumentMaskingService;
use App\Services\DocumentVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CandidateDocumentController extends Controller
{
    public function __construct(
        private readonly DocumentVerificationService $verificationService,
        private readonly DocumentMaskingService $maskingService,
    ) {}

    public function store(UploadDocumentRequest $request, Candidate $candidate): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('upload', $candidate);

        $this->verificationService->upload(
            candidate: $candidate,
            data: $request->validated(),
            file: $request->file('file'),
            actor: $request->user(),
        );

        return redirect()->route('app.candidates.show', ['candidate' => $candidate, 'tab' => 'documents'])
            ->with('status', 'Dokumen berhasil diunggah ke penyimpanan privat dan menunggu verifikasi.');
    }

    public function review(ReviewDocumentRequest $request, CandidateDocument $document): RedirectResponse
    {
        $document->loadMissing('candidate');
        Gate::forUser($request->user())->authorize('verify', $document);

        $this->verificationService->review(
            document: $document,
            decision: $request->validated('decision'),
            notes: $request->validated('notes'),
            officer: $request->user(),
        );

        return back()->with('status', 'Status verifikasi dokumen berhasil diperbarui.');
    }

    public function revealNumber(Request $request, CandidateDocument $document): JsonResponse
    {
        $document->loadMissing('candidate');
        Gate::forUser($request->user())->authorize('viewUnmasked', $document);

        if (! $document->document_number_encrypted) {
            return response()->json(['number' => $document->document_number_masked ?? '-']);
        }

        $plain = $this->maskingService->reveal(
            encryptedValue: $document->document_number_encrypted,
            auditable: $document,
            fieldLabel: 'candidate_documents.document_number',
        );

        return response()->json(['number' => $plain]);
    }

    public function queue(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->query('status', 'pending_review');

        $documents = CandidateDocument::query()
            ->with(['candidate.branch', 'documentType', 'currentFile', 'uploader'])
            ->whereHas('candidate', fn ($q) => $q->forUserBranch($user))
            ->when(in_array($statusFilter, ['pending_review', 'revision_required', 'rejected', 'verified', 'expired'], true),
                fn ($q) => $q->where('verification_status', $statusFilter))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('app.documents.queue', [
            'documents' => $documents,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function expiring(Request $request): View
    {
        $user = $request->user();
        $days = in_array((int) $request->query('days', 60), [30, 60, 90, 180], true)
            ? (int) $request->query('days', 60)
            : 60;

        $documents = CandidateDocument::query()
            ->with(['candidate.branch', 'candidate.placementTrack', 'documentType'])
            ->whereHas('candidate', fn ($q) => $q->forUserBranch($user))
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($days)->toDateString())
            ->orderBy('expiry_date')
            ->paginate(20)
            ->withQueryString();

        return view('app.documents.expiring', [
            'documents' => $documents,
            'days' => $days,
        ]);
    }
}
