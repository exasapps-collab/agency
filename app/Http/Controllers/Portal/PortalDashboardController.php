<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Anti-IDOR: strictly fetch the candidate record bound to the authenticated user
        $candidate = $user->candidate()
            ->with(['branch', 'placementTrack', 'status', 'nationality'])
            ->first();

        $latestConsent = $candidate?->consents()
            ->whereNull('revoked_at')
            ->latest('consented_at')
            ->first();

        return view('portal.dashboard', [
            'user' => $user,
            'candidate' => $candidate,
            'latestConsent' => $latestConsent,
        ]);
    }
}
