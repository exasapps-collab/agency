@extends('layouts.app')

@section('title', 'Monitoring Dokumen Kedaluwarsa')
@section('header', 'Monitoring Dokumen Akan / Sudah Kedaluwarsa')

@section('content')
    <div class="mb-4 flex items-center gap-2 text-xs">
        <span class="text-slate-600">Rentang peringatan:</span>
        @foreach([30, 60, 90, 180] as $d)
            <a href="{{ route('app.documents.expiring', ['days' => $d]) }}"
               class="px-3 py-1.5 rounded-lg border {{ $days === $d ? 'bg-rose-600 text-white border-rose-600 font-medium' : 'bg-white text-slate-700 border-slate-300' }}">
                ≤ {{ $d }} hari
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kandidat & Jalur</th>
                    <th class="px-4 py-3">Dokumen</th>
                    <th class="px-4 py-3">Tanggal Kedaluwarsa</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($documents as $doc)
                    @php $isExpired = $doc->expiry_date->isPast(); @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('app.candidates.show', ['candidate' => $doc->candidate, 'tab' => 'documents']) }}"
                               class="font-medium text-indigo-700 hover:underline">{{ $doc->candidate->full_name }}</a>
                            <div class="text-xs text-slate-500">{{ $doc->candidate->registration_number }} · {{ $doc->candidate->placementTrack?->name }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $doc->documentType?->name }}</td>
                        <td class="px-4 py-3 font-medium {{ $isExpired ? 'text-rose-700' : 'text-amber-700' }}">
                            {{ $doc->expiry_date->format('d/m/Y') }}
                            ({{ $isExpired ? 'Sudah lewat' : now()->diffInDays($doc->expiry_date).' hari lagi' }})
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $doc->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">Tidak ada dokumen yang mendekati kedaluwarsa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $documents->links() }}</div>
@endsection
