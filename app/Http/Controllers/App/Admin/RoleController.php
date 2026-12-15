<?php

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->with(['permissions' => fn ($q) => $q->orderBy('module')->orderBy('name')])
            ->withCount('users')
            ->orderBy('id')
            ->get();

        return view('app.admin.roles.index', ['roles' => $roles]);
    }
}
