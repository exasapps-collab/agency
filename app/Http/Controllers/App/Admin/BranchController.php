<?php

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(): View
    {
        $branches = Branch::query()
            ->withCount(['users', 'candidates'])
            ->orderByDesc('is_headquarters')
            ->orderBy('name')
            ->paginate(15);

        return view('app.admin.branches.index', ['branches' => $branches]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:16', 'alpha_num', 'unique:branches,code'],
            'name' => ['required', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $branch = Branch::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'city' => $validated['city'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_headquarters' => false,
            'is_active' => true,
        ]);

        $this->auditLogService->record(
            event: 'admin.branch_created',
            auditable: $branch,
            newValues: $branch->only(['code', 'name', 'city']),
        );

        return redirect()->route('app.admin.branches.index')
            ->with('status', 'Cabang baru berhasil ditambahkan.');
    }
}
