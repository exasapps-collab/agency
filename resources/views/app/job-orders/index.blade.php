@extends('layouts.app')

@section('title', 'Lowongan / Job Order')
@section('header', 'Daftar Lowongan & Job Order')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-2">
            <select name="track_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Jalur</option>
                @foreach($tracks as $track)
                    <option value="{{ $track->id }}" @selected(request('track_id') == $track->id)>{{ $track->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                @foreach(['draft', 'open', 'paused', 'filled', 'closed'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ strtoupper($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
        </form>

        @if(auth()->user()->hasPermission('job_orders.manage'))
            <a href="{{ route('app.job-orders.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500">
                + Buat Job Order
            </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Lowongan & Employer</th>
                    <th class="px-4 py-3">Jalur & Negara</th>
                    <th class="px-4 py-3">Kuota / Pelamar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($jobOrders as $jo)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-700">{{ $jo->code }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $jo->title }}</div>
                            <div class="text-xs text-slate-500">{{ $jo->employer?->name }} · {{ $jo->jobPosition?->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-0.5 rounded-full font-medium {{ $jo->placementTrack?->code === 'cruise_ship' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $jo->placementTrack?->name }}
                            </span>
                            <div class="text-slate-500 mt-0.5">{{ $jo->country?->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div>Kuota: {{ $jo->quota_filled }} / {{ $jo->quota_needed }}</div>
                            <div class="text-slate-500">{{ $jo->applications_count }} pelamar</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $jo->status === 'open' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ strtoupper($jo->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('app.job-orders.show', $jo) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Detail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada lowongan / job order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $jobOrders->links() }}</div>
@endsection
