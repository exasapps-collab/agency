<?php

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::query()
            ->with(['user', 'branch'])
            ->when($request->filled('event'), fn ($q) => $q->where('event', 'like', '%'.$request->string('event')->trim().'%'))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('app.admin.audit-logs.index', ['logs' => $logs]);
    }
}
