@extends('layouts.app')

@section('title', 'Penempatan & Keberangkatan')
@section('header', 'Penempatan (Cruise Ship & Hospitality)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="flex gap-2 text-xs">
                <a href="{{ route('app.placements.index') }}" class="px-3 py-1.5 rounded-lg border {{ !request('track') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Semua Jalur</a>
                <a href="{{ route('app.placements.index', ['track' => 'cruise_ship']) }}" class="px-3 py-1.5 rounded-lg border {{ request('track') === 'cruise_ship' ? 'bg-sky-700 text-white border-sky-700' : 'bg-white text-slate-700 border-slate-300' }}">Cruise Ship</a>
                <a href="{{ route('app.placements.index', ['track' => 'hospitality']) }}" class="px-3 py-1.5 rounded-lg border {{ request('track') === 'hospitality' ? 'bg-amber-700 text-white border-amber-700' : 'bg-white text-slate-700 border-slate-300' }}">Hospitality</a>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kandidat</th>
                            <th class="px-4 py-3">Employer & Jalur</th>
                            <th class="px-4 py-3">Status & Kesiapan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($placements as $pl)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">{{ $pl->candidate->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $pl->candidate->registration_number }} · {{ $pl->candidate->branch?->code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-medium text-slate-800">{{ $pl->employer?->name }}</div>
                                    <div class="text-slate-500">{{ $pl->placementTrack?->name }} · {{ $pl->jobPosition?->name }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-medium">{{ $pl->status }}</span>
                                    <div class="text-slate-500 mt-0.5">Checklist: {{ $pl->preDepartureChecklist?->readiness_status ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('app.placements.show', $pl) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola →</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data penempatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $placements->links() }}</div>
            </div>
        </div>

        @if(auth()->user()->hasPermission('placements.manage'))
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Buat Penempatan dari Kandidat Lolos Seleksi</h3>
                <form method="POST" action="{{ route('app.placements.store-from-application') }}" class="space-y-3 text-sm">
                    @csrf
                    <select name="candidate_application_id" required class="block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="">-- Pilih Aplikasi Lolos (Offered) --</option>
                        @foreach($passedApplications as $app)
                            <option value="{{ $app->id }}">
                                {{ $app->candidate->registration_number }} — {{ $app->candidate->full_name }} ({{ $app->jobOrder->employer?->name }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                        Buat Penempatan & Checklist
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
