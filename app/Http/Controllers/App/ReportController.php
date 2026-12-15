<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\PlacementTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pipeline = DB::table('candidates as c')
            ->join('branches as b', 'b.id', '=', 'c.branch_id')
            ->join('placement_tracks as pt', 'pt.id', '=', 'c.placement_track_id')
            ->join('candidate_statuses as cs', 'cs.id', '=', 'c.status_id')
            ->whereNull('c.deleted_at')
            ->when(! $user->hasGlobalAccess(), fn ($q) => $q->where('c.branch_id', $user->branch_id))
            ->when($request->filled('track_id'), fn ($q) => $q->where('c.placement_track_id', $request->integer('track_id')))
            ->select('b.code as branch_code', 'pt.name as track_name', 'cs.name as status_name', DB::raw('COUNT(c.id) as total'))
            ->groupBy('b.code', 'pt.name', 'cs.sort_order', 'cs.name')
            ->orderBy('b.code')
            ->orderBy('cs.sort_order')
            ->get();

        return view('app.reports.index', [
            'pipeline' => $pipeline,
            'tracks' => PlacementTrack::where('is_active', true)->get(),
        ]);
    }

    public function exportCandidatesCsv(Request $request): StreamedResponse
    {
        $user = $request->user();

        $candidates = Candidate::query()
            ->with(['branch', 'placementTrack', 'status'])
            ->forUserBranch($user)
            ->when($request->filled('track_id'), fn ($q) => $q->where('placement_track_id', $request->integer('track_id')))
            ->orderBy('registration_number')
            ->get();

        $filename = 'omna-candidates-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($candidates): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No Registrasi', 'Nama Lengkap', 'Cabang', 'Jalur', 'Status', 'Tanggal Daftar']);
            foreach ($candidates as $c) {
                fputcsv($handle, [
                    $c->registration_number,
                    $c->full_name,
                    $c->branch?->code,
                    $c->placementTrack?->name,
                    $c->status?->name,
                    $c->created_at?->format('Y-m-d'),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
