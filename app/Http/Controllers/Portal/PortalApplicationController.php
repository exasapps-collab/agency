<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\JobOrder;
use App\Services\RecruitmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalApplicationController extends Controller
{
    public function __construct(private readonly RecruitmentService $recruitmentService) {}

    public function index(Request $request): View
    {
        $candidate = $request->user()->candidate()
            ->with(['applications.jobOrder.employer', 'applications.currentStage', 'applications.interviews'])
            ->firstOrFail();

        $appliedJobOrderIds = $candidate->applications->pluck('job_order_id')->all();

        $openJobOrders = JobOrder::query()
            ->with(['employer', 'country', 'jobPosition', 'currency'])
            ->where('placement_track_id', $candidate->placement_track_id)
            ->where('status', 'open')
            ->whereNotIn('id', $appliedJobOrderIds)
            ->latest('created_at')
            ->get();

        return view('portal.applications', [
            'candidate' => $candidate,
            'openJobOrders' => $openJobOrders,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        $validated = $request->validate([
            'job_order_id' => ['required', 'integer', 'exists:job_orders,id'],
        ]);

        $jobOrder = JobOrder::query()
            ->where('placement_track_id', $candidate->placement_track_id)
            ->findOrFail($validated['job_order_id']);

        $this->recruitmentService->applyCandidate($candidate, $jobOrder, $request->user());

        return redirect()->route('portal.applications.index')
            ->with('status', "Lamaran Anda untuk {$jobOrder->title} telah dikirim.");
    }
}
