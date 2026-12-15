<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\JobOrder;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $openJobOrders = JobOrder::query()
            ->with(['placementTrack', 'country', 'jobPosition', 'currency'])
            ->where('status', 'open')
            ->latest('created_at')
            ->limit(6)
            ->get();

        $branches = Branch::query()
            ->where('is_active', true)
            ->orderByDesc('is_headquarters')
            ->orderBy('name')
            ->get();

        $openJobsCount = JobOrder::query()->where('status', 'open')->count();

        return view('public.landing', [
            'openJobOrders' => $openJobOrders,
            'branches' => $branches,
            'openJobsCount' => $openJobsCount,
        ]);
    }
}
