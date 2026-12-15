<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CandidateStatus;
use App\Models\PlacementTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch', 'roles');

        $candidateBase = Candidate::query()->forUserBranch($user);

        $totalCandidates = (clone $candidateBase)->count();

        $byTrack = PlacementTrack::query()
            ->where('is_active', true)
            ->get()
            ->map(function (PlacementTrack $track) use ($candidateBase) {
                return [
                    'code' => $track->code,
                    'name' => $track->name,
                    'count' => (clone $candidateBase)->where('placement_track_id', $track->id)->count(),
                ];
            });

        $byStatus = CandidateStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (CandidateStatus $status) use ($candidateBase) {
                return [
                    'code' => $status->code,
                    'name' => $status->name,
                    'count' => (clone $candidateBase)->where('status_id', $status->id)->count(),
                ];
            });

        $expiringDocumentsCount = DB::table('candidate_documents as cd')
            ->join('candidates as c', 'c.id', '=', 'cd.candidate_id')
            ->whereNull('c.deleted_at')
            ->when(! $user->hasGlobalAccess(), fn ($q) => $q->where('c.branch_id', $user->branch_id))
            ->where('cd.verification_status', 'verified')
            ->whereNotNull('cd.expiry_date')
            ->whereBetween('cd.expiry_date', [now()->toDateString(), now()->addDays(60)->toDateString()])
            ->count();

        $pendingDocumentsCount = DB::table('candidate_documents as cd')
            ->join('candidates as c', 'c.id', '=', 'cd.candidate_id')
            ->whereNull('c.deleted_at')
            ->when(! $user->hasGlobalAccess(), fn ($q) => $q->where('c.branch_id', $user->branch_id))
            ->where('cd.verification_status', 'pending_review')
            ->count();

        $financeSummary = null;
        if ($user->hasPermission('dashboard.view_finance')) {
            $invoiceQuery = DB::table('invoices')
                ->whereNotIn('status', ['draft', 'voided'])
                ->when(! $user->hasGlobalAccess(), fn ($q) => $q->where('branch_id', $user->branch_id));

            $financeSummary = [
                'total_billed' => (float) (clone $invoiceQuery)->sum('total_amount'),
                'total_paid' => (float) (clone $invoiceQuery)->sum('paid_amount'),
                'overdue_count' => (int) (clone $invoiceQuery)->where('status', 'overdue')->count(),
            ];
        }

        return view('app.dashboard', [
            'user' => $user,
            'totalCandidates' => $totalCandidates,
            'byTrack' => $byTrack,
            'byStatus' => $byStatus,
            'expiringDocumentsCount' => $expiringDocumentsCount,
            'pendingDocumentsCount' => $pendingDocumentsCount,
            'financeSummary' => $financeSummary,
        ]);
    }
}
