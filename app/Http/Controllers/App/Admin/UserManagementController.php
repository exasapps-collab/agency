<?php

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['branch', 'roles'])
            ->where('user_type', 'staff')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search')->trim().'%';
                $q->where(fn ($sub) => $sub->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->integer('branch_id')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('app.admin.users.index', [
            'users' => $users,
            'branches' => Branch::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('app.admin.users.create', [
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'roles' => Role::query()->where('name', '!=', 'candidate')->orderBy('display_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        // Prevent non-super_admin from assigning super_admin role
        $superAdminRoleId = Role::query()->where('name', 'super_admin')->value('id');
        if (in_array($superAdminRoleId, array_map('intval', $validated['role_ids']), true)
            && ! $request->user()->hasRole('super_admin')) {
            abort(403, 'Hanya Super Admin yang dapat menetapkan role Super Admin.');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'branch_id' => $validated['branch_id'],
            'password' => Hash::make($validated['password']),
            'user_type' => 'staff',
            'is_active' => true,
        ]);

        $syncData = [];
        foreach ($validated['role_ids'] as $roleId) {
            $syncData[$roleId] = ['branch_id' => $validated['branch_id']];
        }
        $user->roles()->sync($syncData);

        $this->auditLogService->record(
            event: 'admin.user_created',
            auditable: $user,
            newValues: [
                'email' => $user->email,
                'branch_id' => $user->branch_id,
                'role_ids' => $validated['role_ids'],
            ],
        );

        return redirect()->route('app.admin.users.index')
            ->with('status', 'Akun staf berhasil dibuat.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $oldStatus = $user->is_active;
        $user->forceFill(['is_active' => ! $oldStatus])->save();

        $this->auditLogService->record(
            event: 'admin.user_status_toggled',
            auditable: $user,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $user->is_active],
        );

        return back()->with('status', 'Status akun pengguna berhasil diperbarui.');
    }
}
