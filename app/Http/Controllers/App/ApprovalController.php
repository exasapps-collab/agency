<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\ApprovalRequest;
use App\Services\DepartureReadinessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(private readonly DepartureReadinessService $readinessService) {}

    public function index(): View
    {
        $approvals = ApprovalRequest::query()
            ->with(['branch', 'requester', 'histories.actor'])
            ->latest('created_at')
            ->paginate(20);

        return view('app.approvals.index', ['approvals' => $approvals]);
    }

    public function decide(Request $request, ApprovalRequest $approval): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $this->readinessService->decideOverride(
            approval: $approval,
            decision: $validated['decision'],
            notes: $validated['notes'],
            manager: $request->user(),
        );

        return back()->with('status', 'Keputusan persetujuan telah disimpan dan dicatat pada audit log.');
    }
}
