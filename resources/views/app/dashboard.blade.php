@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Operasional')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Kandidat</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalCandidates) }}</div>
            <div class="mt-1 text-xs text-slate-500">
                {{ $user->hasGlobalAccess() ? 'Seluruh cabang' : 'Cabang '.$user->branch?->name }}
            </div>
        </div>

        @foreach($byTrack as $track)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Jalur {{ $track['name'] }}</div>
                <div class="mt-2 text-3xl font-bold text-indigo-700">{{ number_format($track['count']) }}</div>
                <div class="mt-1 text-xs text-slate-500">Kandidat terdaftar</div>
            </div>
        @endforeach

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Perhatian Dokumen</div>
            <div class="mt-2 flex items-baseline gap-3">
                <span class="text-2xl font-bold text-amber-600">{{ number_format($pendingDocumentsCount) }}</span>
                <span class="text-xs text-slate-500">menunggu cek</span>
            </div>
            <div class="mt-1 text-xs text-rose-600">
                {{ number_format($expiringDocumentsCount) }} dokumen kedaluwarsa ≤ 60 hari
            </div>
        </div>
    </div>

    @if($financeSummary !== null)
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-900">Ringkasan Keuangan (Sesuai Hak Akses)</h3>
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-medium">Akses Terbatas</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-3 rounded-lg bg-slate-50">
                    <div class="text-xs text-slate-500">Total Tagihan Terbit</div>
                    <div class="mt-1 text-lg font-bold text-slate-900">{{ number_format($financeSummary['total_billed'], 2, ',', '.') }}</div>
                </div>
                <div class="p-3 rounded-lg bg-emerald-50">
                    <div class="text-xs text-emerald-700">Total Terbayar</div>
                    <div class="mt-1 text-lg font-bold text-emerald-800">{{ number_format($financeSummary['total_paid'], 2, ',', '.') }}</div>
                </div>
                <div class="p-3 rounded-lg bg-rose-50">
                    <div class="text-xs text-rose-700">Tagihan Jatuh Tempo</div>
                    <div class="mt-1 text-lg font-bold text-rose-800">{{ number_format($financeSummary['overdue_count']) }} invoice</div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
        <h3 class="text-sm font-semibold text-slate-900 mb-4">Pipeline Kandidat per Status</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @foreach($byStatus as $st)
                <div class="rounded-lg border border-slate-200 p-3">
                    <div class="text-xs text-slate-500 truncate" title="{{ $st['name'] }}">{{ $st['name'] }}</div>
                    <div class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($st['count']) }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
