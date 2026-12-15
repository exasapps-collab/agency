<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Certificate;
use App\Models\PlacementTrack;
use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $trainings = Training::query()
            ->with('placementTrack')
            ->withCount('sessions')
            ->orderBy('title')
            ->paginate(15);

        $sessions = TrainingSession::query()
            ->with(['training', 'branch'])
            ->withCount('participants')
            ->latest('start_datetime')
            ->limit(15)
            ->get();

        return view('app.trainings.index', [
            'trainings' => $trainings,
            'sessions' => $sessions,
            'tracks' => PlacementTrack::where('is_active', true)->get(),
            'candidates' => Candidate::query()->forUserBranch($request->user())->orderBy('full_name')->limit(100)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:trainings,code'],
            'title' => ['required', 'string', 'max:160'],
            'training_category' => ['required', 'in:internal_agency,external_certification'],
            'placement_track_id' => ['nullable', 'integer', 'exists:placement_tracks,id'],
            'provider_name' => ['nullable', 'string', 'max:150'],
            'duration_hours' => ['nullable', 'integer', 'min:1'],
        ]);

        Training::create(array_merge($validated, [
            'code' => strtoupper($validated['code']),
            'is_active' => true,
        ]));

        return back()->with('status', 'Katalog pelatihan berhasil ditambahkan.');
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'training_id' => ['required', 'integer', 'exists:trainings,id'],
            'session_code' => ['required', 'string', 'max:40', 'unique:training_sessions,session_code'],
            'instructor_name' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:160'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after_or_equal:start_datetime'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
        ]);

        TrainingSession::create(array_merge($validated, [
            'branch_id' => $request->user()->branch_id,
            'status' => 'scheduled',
        ]));

        return back()->with('status', 'Jadwal sesi pelatihan berhasil dibuat.');
    }

    public function enrollParticipant(Request $request, TrainingSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'attendance_status' => ['required', 'in:registered,present,absent,excused'],
            'evaluation_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'completion_status' => ['required', 'in:enrolled,passed,failed,dropped'],
        ]);

        $session->participants()->updateOrCreate(
            ['candidate_id' => $validated['candidate_id']],
            [
                'attendance_status' => $validated['attendance_status'],
                'evaluation_score' => $validated['evaluation_score'] ?? null,
                'completion_status' => $validated['completion_status'],
            ]
        );

        return back()->with('status', 'Peserta pelatihan berhasil dicatat.');
    }

    public function storeCertificate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'certificate_source' => ['required', 'in:internal_training,official_authority'],
            'certificate_name' => ['required', 'string', 'max:160'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'issuing_body' => ['required', 'string', 'max:150'],
            'issued_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issued_date'],
        ]);

        Certificate::create(array_merge($validated, [
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]));

        return back()->with('status', 'Sertifikat kandidat berhasil disimpan.');
    }
}
