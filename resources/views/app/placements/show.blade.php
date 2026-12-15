@extends('layouts.app')

@section('title', 'Detail Penempatan')
@section('header', 'Kontrak, Checklist & Kesiapan Keberangkatan')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $placement->placementTrack->code === 'cruise_ship' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $placement->placementTrack->name }}
                </span>
                <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $placement->candidate->full_name }}</h1>
                <p class="text-xs text-slate-500">{{ $placement->candidate->registration_number }} · {{ $placement->employer?->name }} · {{ $placement->jobPosition?->name }} ({{ $placement->country?->name }})</p>
            </div>
            <div class="text-right text-xs">
                <div>Status Penempatan: <strong class="text-indigo-700">{{ $placement->status }}</strong></div>
                <div>Status Kesiapan: <strong>{{ $placement->preDepartureChecklist?->readiness_status ?? '-' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Checklist & Gate --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Panel Evaluasi Gate Ready to Depart --}}
            <div class="rounded-xl border p-5 {{ $readiness['is_ready'] ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
                <h3 class="text-sm font-semibold {{ $readiness['is_ready'] ? 'text-emerald-900' : 'text-amber-900' }}">
                    Gate Kesiapan Keberangkatan: {{ $readiness['is_ready'] ? 'MEMENUHI SYARAT' : 'BELUM MEMENUHI PRASYARAT WAJIB' }}
                </h3>

                @if(!$readiness['is_ready'])
                    <ul class="mt-2 list-disc pl-5 text-xs text-amber-900 space-y-1">
                        @foreach($readiness['blockers'] as $blocker)
                            <li>{{ $blocker }}</li>
                        @endforeach
                    </ul>

                    @if(auth()->user()->hasPermission('departures.override.request'))
                        <form method="POST" action="{{ route('app.placements.override.request', $placement) }}" class="mt-4 flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="reason" required placeholder="Alasan pengajuan override ke Manager (min 10 karakter)..."
                                   class="flex-1 rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-700 text-white text-xs font-medium hover:bg-amber-800">
                                Ajukan Override Manager
                            </button>
                        </form>
                    @endif
                @elseif(auth()->user()->hasPermission('placements.manage'))
                    <form method="POST" action="{{ route('app.placements.ready-to-depart', $placement) }}" class="mt-3 flex flex-wrap gap-2">
                        @csrf
                        <input type="datetime-local" name="scheduled_departure_at" class="rounded-lg border border-emerald-300 bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" name="origin_port_or_airport" placeholder="Bandara/Pelabuhan Asal" class="rounded-lg border border-emerald-300 bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" name="destination_port_or_airport" placeholder="Tujuan / Port of Embarkation" class="rounded-lg border border-emerald-300 bg-white px-2.5 py-1.5 text-xs">
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800">
                            Tetapkan Ready to Depart
                        </button>
                    </form>
                @endif
            </div>

            {{-- Checklist Pra-Keberangkatan --}}
            @if($placement->preDepartureChecklist)
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-slate-900">Checklist Pra-Keberangkatan ({{ $placement->placementTrack->name }})</h3>
                        @if(!$placement->preDepartureChecklist->briefing_completed_at && auth()->user()->hasPermission('placements.manage'))
                            <form method="POST" action="{{ route('app.placements.briefing', $placement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1 rounded-lg bg-slate-900 text-white text-xs font-medium">
                                    Tandai Pre-Departure Briefing Selesai
                                </button>
                            </form>
                        @elseif($placement->preDepartureChecklist->briefing_completed_at)
                            <span class="text-xs text-emerald-700 font-medium">Briefing selesai: {{ $placement->preDepartureChecklist->briefing_completed_at->format('d/m/Y') }}</span>
                        @endif
                    </div>

                    <div class="space-y-2">
                        @foreach($placement->preDepartureChecklist->items as $item)
                            <div class="flex items-center justify-between p-3 rounded-lg border border-slate-200 text-sm">
                                <div>
                                    <span class="{{ $item->is_completed ? 'line-through text-slate-400' : 'text-slate-800' }}">{{ $item->item_name }}</span>
                                    @if($item->is_mandatory)<span class="ml-1 text-xs text-rose-600 font-semibold">*Wajib</span>@endif
                                </div>
                                @if(auth()->user()->hasPermission('placements.manage'))
                                    <form method="POST" action="{{ route('app.checklist-items.toggle', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded text-xs font-medium {{ $item->is_completed ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $item->is_completed ? 'Selesai ✓' : 'Tandai Selesai' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Kontrak Kerja --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Kontrak Kerja</h3>
                @foreach($placement->contracts as $ctr)
                    <div class="p-3 rounded-lg border border-slate-200 mb-2 text-xs">
                        <div class="font-mono font-semibold text-indigo-700">{{ $ctr->contract_number }} (v{{ $ctr->version_number }})</div>
                        <div class="mt-1">{{ $ctr->currency?->code }} {{ number_format($ctr->salary_amount, 2) }} · Mulai {{ $ctr->start_date->format('d/m/Y') }}</div>
                        <div class="mt-1 flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-slate-100">{{ $ctr->status }}</span>
                            @if($ctr->status !== 'signed' && auth()->user()->hasPermission('placements.manage'))
                                <form method="POST" action="{{ route('app.contracts.sign', $ctr) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-emerald-700 font-semibold hover:underline">Tandai Signed</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if(auth()->user()->hasPermission('placements.manage'))
                    <form method="POST" action="{{ route('app.placements.contracts.store', $placement) }}" class="mt-4 space-y-2 text-xs border-t border-slate-200 pt-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" step="0.01" name="salary_amount" placeholder="Gaji" required class="rounded-lg border border-slate-300 px-2 py-1.5">
                            <select name="currency_id" class="rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                                @foreach($currencies as $cur)<option value="{{ $cur->id }}">{{ $cur->code }}</option>@endforeach
                            </select>
                        </div>
                        <input type="date" name="start_date" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5">
                        <select name="status" class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                            <option value="offered">Offered</option>
                            <option value="signed">Signed (Sudah Ditandatangani)</option>
                        </select>
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-indigo-600 text-white font-medium">+ Terbitkan Kontrak</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
