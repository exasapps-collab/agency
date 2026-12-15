@extends('layouts.app')

@section('title', 'Audit Log')
@section('header', 'Riwayat Aktivitas & Audit Log')

@section('content')
    <form method="GET" class="mb-4 flex items-center gap-2">
        <input type="text" name="event" value="{{ request('event') }}" placeholder="Filter event (mis. auth., admin., candidate.)"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white w-72">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Cabang</th>
                    <th class="px-4 py-3">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-indigo-700">{{ $log->event }}</td>
                        <td class="px-4 py-3 text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $log->branch?->code ?? '-' }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada catatan audit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
