<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CandidateRegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Branch;
use App\Models\Country;
use App\Models\PlacementTrack;
use App\Services\AuditLogService;
use App\Services\CandidateRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalAuthController extends Controller
{
    public function __construct(
        private readonly CandidateRegistrationService $registrationService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isCandidate() ? 'portal.dashboard' : 'app.dashboard');
        }

        return view('auth.portal-login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'user_type' => 'candidate',
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi kandidat tidak valid.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $this->auditLogService->record(
            event: 'auth.candidate_login',
            auditable: $user,
            userId: $user->id,
            branchId: $user->branch_id,
        );

        return redirect()->intended(route('portal.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.portal-register', [
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(),
            'tracks' => PlacementTrack::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function register(CandidateRegisterRequest $request): RedirectResponse
    {
        $user = $this->registrationService->registerFromPortal(
            data: $request->validated(),
            ipAddress: $request->ip(),
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.dashboard')
            ->with('status', 'Pendaftaran berhasil! Nomor registrasi Anda telah diterbitkan.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $this->auditLogService->record(
                event: 'auth.candidate_logout',
                auditable: $user,
                userId: $user->id,
                branchId: $user->branch_id,
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }
}
