@extends('layouts.app')

@section('title', 'Data Kandidat')
@section('header', 'Manajemen Data Kandidat')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. registrasi, email..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white w-64">

            @if(auth()->user()->hasGlobalAccess())
                <select name="branch_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                            {{ $branch->name }} ({{ $branch->code }})
                        </option>
                    @endforeach
                </select>
            @endif

            <select name="track_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Jalur</option>
                @foreach($tracks as $track)
                    <option value="{{ $track->id }}" @selected(request('track_id') == $track->id)>{{ $track->name }}</option>
                @endforeach
            </select>

            <select name="status_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>{{ $status->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">Filter</button>
        </form>

        @if(auth()->user()->hasPermission('candidates.create'))
            <a href="{{ route('app.candidates.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500">
                + Daftarkan Kandidat
            </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. Registrasi</th>
                    <th class="px-4 py-3">Nama Kandidat</th>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">Jalur & Posisi Minat</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($candidates as $candidate)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-700 whitespace-nowrap">
                            {{ $candidate->registration_number }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $candidate->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $candidate->phone_primary }} {{ $candidate->email ? '· '.$candidate->email : '' }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $candidate->branch?->code }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $candidate->placementTrack?->code === 'cruise_ship' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $candidate->placementTrack?->name }}
                            </span>
                            @if($candidate->preferredPosition)
                                <div class="text-xs text-slate-500 mt-0.5">{{ $candidate->preferredPosition->name }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                {{ $candidate->status?->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('app.candidates.show', $candidate) }}"
                               class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada kandidat yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $candidates->links() }}</div>
@endsection
