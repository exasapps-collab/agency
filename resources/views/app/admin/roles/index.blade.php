@extends('layouts.app')

@section('title', 'Role & Hak Akses')
@section('header', 'Daftar Role & Matriks Hak Akses')

@section('content')
    <div class="space-y-4">
        @foreach($roles as $role)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">{{ $role->display_name }}</h3>
                        <p class="text-xs text-slate-500 font-mono">{{ $role->name }} · Scope: {{ $role->scope }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 font-medium">
                        {{ $role->users_count }} pengguna
                    </span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($role->permissions as $perm)
                        <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs font-mono">
                            {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-xs text-slate-400">Tidak memiliki izin back-office (akses khusus portal mandiri).</span>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection
