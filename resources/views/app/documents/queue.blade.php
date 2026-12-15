@extends('layouts.app')

@section('title', 'Antrean Verifikasi Dokumen')
@section('header', 'Antrean Verifikasi Dokumen')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2 text-xs">
        @foreach(['pending_review' => 'Menunggu Pemeriksaan', 'revision_required' => 'Perlu Perbaikan', 'rejected' => 'Ditolak', 'verified' => 'Valid', 'expired' => 'Kedaluwarsa'] as $st => $label)
            <a href="{{ route('app.documents.queue', ['status' => $st]) }}"
               class="px-3 py-1.5 rounded-lg border {{ $statusFilter === $st ? 'bg-slate-900 text-white border-slate-900 font-medium' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kandidat</th>
                    <th class="px-4 py-3">Dokumen</th>
                    <th class="px-4 py-3">Versi</th>
                    <th class="px-4 py-3">Kedaluwarsa</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($documents as $doc)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('app.candidates.show', ['candidate' => $doc->candidate, 'tab' => 'documents']) }}"
                               class="font-medium text-indigo-700 hover:underline">
                                {{ $doc->candidate->full_name }}
                            </a>
                            <div class="text-xs text-slate-500 font-mono">{{ $doc->candidate->registration_number }} · {{ $doc->candidate->branch?->code }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $doc->documentType?->name }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $doc->document_number_masked ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">v{{ $doc->version_number }}</td>
                        <td class="px-4 py-3 text-xs">{{ $doc->expiry_date?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @if(auth()->user()->hasPermission('documents.download') && $doc->currentFile)
                                <a href="{{ route('files.download', $doc->currentFile->uuid) }}" class="text-xs text-slate-700 hover:text-indigo-600">Unduh</a>
                            @endif
                            <a href="{{ route('app.candidates.show', ['candidate' => $doc->candidate, 'tab' => 'documents']) }}"
                               class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Periksa →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada dokumen pada status ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $documents->links() }}</div>
@endsection
