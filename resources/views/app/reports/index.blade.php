@extends('layouts.app')

@section('title', 'Laporan & Ekspor')
@section('header', 'Laporan Operasional & Ekspor Data')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex items-center gap-2">
            <select name="track_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Jalur</option>
                @foreach($tracks as $track)
                    <option value="{{ $track->id }}" @selected(request('track_id') == $track->id)>{{ $track->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Terapkan Filter</button>
        </form>

        @if(auth()->user()->hasPermission('reports.export'))
            <a href="{{ route('app.reports.candidates.export', request()->query()) }}"
               class="px-4 py-2 rounded-lg bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">
                Ekspor CSV Kandidat
            </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">Jalur</th>
                    <th class="px-4 py-3">Status Kandidat</th>
                    <th class="px-4 py-3 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($pipeline as $row)
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">{{ $row->branch_code }}</td>
                        <td class="px-4 py-3">{{ $row->track_name }}</td>
                        <td class="px-4 py-3">{{ $row->status_name }}</td>
                        <td class="px-4 py-3 text-right font-bold">{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data untuk laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
