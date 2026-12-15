@extends('layouts.app')

@section('title', 'Pengguna Staf')
@section('header', 'Manajemen Pengguna Staf')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
            <select name="branch_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Cabang</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                        {{ $branch->name }} ({{ $branch->code }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">Filter</button>
        </form>

        <a href="{{ route('app.admin.users.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500">
            + Tambah Staf
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama & Email</th>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Login Terakhir</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($users as $staff)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $staff->name }}</div>
                            <div class="text-xs text-slate-500">{{ $staff->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $staff->branch?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach($staff->roles as $role)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700 font-medium">
                                        {{ $role->display_name }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($staff->is_active)
                                <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 font-medium">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs bg-rose-50 text-rose-700 font-medium">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ $staff->last_login_at?->format('d/m/Y H:i') ?? 'Belum pernah' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($staff->id !== auth()->id())
                                <form method="POST" action="{{ route('app.admin.users.toggle-active', $staff) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium {{ $staff->is_active ? 'text-rose-600 hover:text-rose-800' : 'text-emerald-600 hover:text-emerald-800' }}">
                                        {{ $staff->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data staf.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
