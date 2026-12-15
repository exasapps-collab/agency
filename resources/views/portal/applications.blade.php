@extends('layouts.portal')

@section('title', 'Lowongan & Lamaran')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-6">Lowongan Terbuka & Status Lamaran Saya</h1>

    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Riwayat Lamaran Saya ({{ $candidate->applications->count() }})</h2>
            <div class="space-y-3">
                @forelse($candidate->applications as $app)
                    <div class="p-4 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $app->jobOrder->title }}</div>
                            <div class="text-xs text-slate-500">{{ $app->jobOrder->employer?->name }} · Tahap: {{ $app->currentStage?->name }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 w-fit">
                            {{ $app->statusLabel() }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Anda belum melamar lowongan apa pun.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Lowongan Terbuka Sesuai Jalur Anda</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($openJobOrders as $jo)
                    <div class="p-4 rounded-lg border border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-mono text-indigo-700">{{ $jo->code }}</div>
                            <div class="font-semibold text-slate-900 mt-1">{{ $jo->title }}</div>
                            <div class="text-xs text-slate-500 mt-1">
                                {{ $jo->employer?->name }} · {{ $jo->country?->name }} · Kontrak {{ $jo->contract_duration_months ?? '-' }} bln
                            </div>
                        </div>
                        <form method="POST" action="{{ route('portal.applications.store') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="job_order_id" value="{{ $jo->id }}">
                            <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-500">
                                Lamar Lowongan Ini
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada lowongan baru yang terbuka pada jalur Anda saat ini.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
