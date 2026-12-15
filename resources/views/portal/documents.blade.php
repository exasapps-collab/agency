@extends('layouts.portal')

@section('title', 'Dokumen Saya')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-2">Dokumen Persyaratan Saya</h1>
    <p class="text-sm text-slate-500 mb-6">
        Jalur Penempatan: <strong>{{ $candidate->placementTrack?->name }}</strong>. Semua file disimpan secara privat dan diverifikasi oleh Document Officer.
    </p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Daftar Dokumen Wajib Jalur Anda</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($requiredRules as $rule)
                        @php $doc = $candidate->documents->firstWhere('document_type_id', $rule->document_type_id); @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs border {{ $doc?->verification_status === 'verified' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($doc ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-slate-50 border-slate-200 text-slate-600') }}">
                            {{ $rule->documentType?->name }} ({{ $doc ? $doc->statusLabel() : 'Belum Unggah' }})
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Dokumen</th>
                            <th class="px-4 py-3">No. Dokumen</th>
                            <th class="px-4 py-3">Kedaluwarsa</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">File</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($candidate->documents as $doc)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">{{ $doc->documentType?->name }}</div>
                                    <div class="text-xs text-slate-500">Versi {{ $doc->version_number }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $doc->document_number_masked ?? '-' }}</td>
                                <td class="px-4 py-3 text-xs">{{ $doc->expiry_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ match($doc->verification_status) {
                                            'verified' => 'bg-emerald-50 text-emerald-700',
                                            'pending_review' => 'bg-amber-50 text-amber-700',
                                            'revision_required' => 'bg-orange-50 text-orange-700',
                                            default => 'bg-rose-50 text-rose-700'
                                        } }}">
                                        {{ $doc->statusLabel() }}
                                    </span>
                                    @if($doc->verification_notes)
                                        <div class="text-xs text-rose-600 mt-1">{{ $doc->verification_notes }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($doc->currentFile)
                                        <a href="{{ route('files.download', $doc->currentFile->uuid) }}" class="text-xs font-medium text-indigo-600 hover:underline">
                                            Unduh
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Anda belum mengunggah dokumen apa pun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
            <h2 class="text-sm font-semibold text-slate-900 mb-3">Unggah / Perbarui Dokumen</h2>
            @if ($errors->any())
                <div class="mb-3 rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('portal.documents.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700">Jenis Dokumen</label>
                    <select name="document_type_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($documentTypes as $dt)
                            <option value="{{ $dt->id }}">{{ $dt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Nomor Dokumen</label>
                    <input type="text" name="document_number" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Instansi Penerbit</label>
                    <input type="text" name="issuing_authority" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Tgl Terbit</label>
                        <input type="date" name="issued_date" class="mt-1 block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Tgl Kedaluwarsa</label>
                        <input type="date" name="expiry_date" class="mt-1 block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">File (PDF/JPG/PNG, maks 5 MB)</label>
                    <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required class="mt-1 block w-full text-xs">
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                    Unggah Dokumen
                </button>
            </form>
        </div>
    </div>
@endsection
