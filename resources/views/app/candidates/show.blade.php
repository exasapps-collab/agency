@extends('layouts.app')

@section('title', $candidate->full_name)
@section('header', 'Detail Kandidat')

@section('content')
    {{-- Header Ringkasan Kandidat --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-semibold px-2.5 py-0.5 rounded bg-indigo-50 text-indigo-700">
                        {{ $candidate->registration_number }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $candidate->placementTrack?->code === 'cruise_ship' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $candidate->placementTrack?->name }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                        {{ $candidate->status?->name }}
                    </span>
                </div>
                <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $candidate->full_name }}</h1>
                <div class="mt-1 text-xs text-slate-500">
                    Cabang {{ $candidate->branch?->name }} · {{ $candidate->phone_primary }} {{ $candidate->email ? '· '.$candidate->email : '' }}
                </div>
            </div>

            @if(auth()->user()->hasPermission('candidates.update'))
                <form method="POST" action="{{ route('app.candidates.update-status', $candidate) }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status_id" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                        @foreach($statuses as $st)
                            <option value="{{ $st->id }}" @selected($candidate->status_id == $st->id)>{{ $st->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="reason" placeholder="Alasan perubahan status..." required
                           class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs w-48">
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">
                        Ubah Status
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <div class="border-b border-slate-200 mb-6 flex gap-4 overflow-x-auto text-sm">
        @php
            $tabs = [
                'profile' => 'Profil & Riwayat',
                'documents' => 'Dokumen ('.$candidate->documents->count().')',
                'notes' => 'Catatan Internal',
                'history' => 'Riwayat Status',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            @if($key !== 'notes' || auth()->user()->hasPermission('candidates.notes.view'))
                <a href="{{ route('app.candidates.show', ['candidate' => $candidate, 'tab' => $key]) }}"
                   class="pb-3 border-b-2 whitespace-nowrap {{ $activeTab === $key ? 'border-indigo-600 text-indigo-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                    {{ $label }}
                </a>
            @endif
        @endforeach
    </div>

    {{-- TAB: PROFIL --}}
    @if($activeTab === 'profile')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">Identitas & Informasi Dasar</h3>
                <dl class="grid grid-cols-2 gap-y-3 text-sm">
                    <dt class="text-slate-500">Nomor Identitas</dt>
                    <dd class="font-mono text-slate-900">{{ $candidate->national_id_masked ?? '-' }}</dd>
                    <dt class="text-slate-500">Tempat / Tgl Lahir</dt>
                    <dd class="text-slate-900">{{ $candidate->birth_place ?? '-' }}, {{ $candidate->birth_date?->format('d/m/Y') ?? '-' }}</dd>
                    <dt class="text-slate-500">Kewarganegaraan</dt>
                    <dd class="text-slate-900">{{ $candidate->nationality?->name ?? '-' }}</dd>
                    <dt class="text-slate-500">Posisi Diminati</dt>
                    <dd class="text-slate-900">{{ $candidate->preferredPosition?->name ?? '-' }}</dd>
                    <dt class="text-slate-500">Sumber Referensi</dt>
                    <dd class="text-slate-900">{{ $candidate->referral_source ?? '-' }}</dd>
                    <dt class="text-slate-500">Data Consent</dt>
                    <dd class="text-emerald-700">
                        {{ $candidate->consents->first() ? 'Disetujui ('.$candidate->consents->first()->privacy_policy_version.')' : 'Belum tercatat' }}
                    </dd>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">Pendidikan</h3>
                    @forelse($candidate->educations as $edu)
                        <div class="text-sm border-l-2 border-indigo-200 pl-3 mb-2">
                            <div class="font-medium">{{ $edu->level }} — {{ $edu->institution_name }}</div>
                            <div class="text-xs text-slate-500">{{ $edu->major ?? '-' }} ({{ $edu->start_year }}–{{ $edu->end_year }})</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data pendidikan.</p>
                    @endforelse
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">Pengalaman Kerja</h3>
                    @forelse($candidate->workExperiences as $exp)
                        <div class="text-sm border-l-2 border-slate-200 pl-3 mb-2">
                            <div class="font-medium">{{ $exp->position_title }} — {{ $exp->company_name }}</div>
                            <div class="text-xs text-slate-500">
                                {{ $exp->vessel_or_facility_name ? $exp->vessel_or_facility_name.' · ' : '' }}
                                {{ $exp->start_date->format('m/Y') }} – {{ $exp->end_date?->format('m/Y') ?? 'Sekarang' }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data pengalaman kerja.</p>
                    @endforelse
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">Kontak Darurat</h3>
                    @forelse($candidate->emergencyContacts as $ec)
                        <div class="text-sm">{{ $ec->name }} ({{ $ec->relationship }}) — <span class="font-mono text-xs">{{ $ec->phone }}</span></div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada kontak darurat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    {{-- TAB: DOKUMEN --}}
    @if($activeTab === 'documents')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-4">
                {{-- Checklist Syarat Dokumen per Jalur --}}
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                        Persyaratan Dokumen Jalur {{ $candidate->placementTrack?->name }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($requiredRules as $rule)
                            @php
                                $uploaded = $candidate->documents->firstWhere('document_type_id', $rule->document_type_id);
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg text-xs border {{ $uploaded?->verification_status === 'verified' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($uploaded ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-slate-50 border-slate-200 text-slate-600') }}">
                                {{ $rule->documentType?->name }}
                                {{ $rule->is_mandatory ? '*' : '' }}
                                ({{ $uploaded ? $uploaded->statusLabel() : 'Belum Unggah' }})
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Daftar Dokumen Terunggah --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Jenis Dokumen</th>
                                <th class="px-4 py-3">Nomor (Tersamar)</th>
                                <th class="px-4 py-3">Kedaluwarsa</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($candidate->documents as $doc)
                                <tr x-data="{ revealed: null, showReview: false }">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-slate-900">{{ $doc->documentType?->name }}</div>
                                        <div class="text-xs text-slate-500">v{{ $doc->version_number }} · {{ $doc->issuing_authority ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs">
                                        <span x-text="revealed ?? '{{ $doc->document_number_masked ?? '-' }}'"></span>
                                        @if($doc->document_number_encrypted && auth()->user()->hasPermission('documents.view_unmasked'))
                                            <button type="button"
                                                    @click="fetch('{{ route('app.documents.reveal', $doc) }}').then(r => r.json()).then(d => revealed = d.number)"
                                                    class="ml-1 text-indigo-600 hover:underline text-[11px]">
                                                Lihat
                                            </button>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs whitespace-nowrap">
                                        {{ $doc->expiry_date?->format('d/m/Y') ?? 'Tidak ada' }}
                                    </td>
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
                                            <div class="text-xs text-slate-500 mt-0.5">{{ $doc->verification_notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        @if(auth()->user()->hasPermission('documents.download') && $doc->currentFile)
                                            <a href="{{ route('files.download', $doc->currentFile->uuid) }}"
                                               class="text-xs font-medium text-slate-700 hover:text-indigo-600">Unduh</a>
                                        @endif
                                        @if(auth()->user()->hasPermission('documents.verify'))
                                            <button type="button" @click="showReview = !showReview"
                                                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                                Verifikasi
                                            </button>
                                        @endif

                                        @if(auth()->user()->hasPermission('documents.verify'))
                                            <div x-show="showReview" x-cloak class="mt-2 p-3 rounded-lg bg-slate-50 border border-slate-200 text-left">
                                                <form method="POST" action="{{ route('app.documents.review', $doc) }}" class="space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="decision" class="block w-full rounded border border-slate-300 px-2 py-1 text-xs bg-white">
                                                        <option value="verified">Setujui (Valid)</option>
                                                        <option value="revision_required">Minta Perbaikan</option>
                                                        <option value="rejected">Tolak Dokumen</option>
                                                    </select>
                                                    <input type="text" name="notes" placeholder="Catatan verifikasi / alasan..."
                                                           class="block w-full rounded border border-slate-300 px-2 py-1 text-xs">
                                                    <button type="submit" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs font-medium">
                                                        Simpan Keputusan
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada dokumen yang diunggah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Form Unggah Dokumen Privat --}}
            @if(auth()->user()->hasPermission('documents.upload'))
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">Unggah Dokumen ke Private Storage</h3>
                    <form method="POST" action="{{ route('app.candidates.documents.store', $candidate) }}" enctype="multipart/form-data" class="space-y-3 text-sm">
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
                            <label class="block text-xs font-medium text-slate-700">Nomor Dokumen (otomatis terenkripsi)</label>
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
                            <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required
                                   class="mt-1 block w-full text-xs text-slate-600">
                        </div>
                        <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                            Unggah Dokumen
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @endif

    {{-- TAB: CATATAN INTERNAL --}}
    @if($activeTab === 'notes' && auth()->user()->hasPermission('candidates.notes.view'))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-3">
                @forelse($notes as $note)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                            <span class="font-semibold text-slate-800">{{ $note->author?->name }}</span>
                            <span>{{ $note->note_category }} · {{ $note->visibility }} · {{ $note->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-sm text-slate-700 whitespace-pre-line">{{ $note->content }}</p>
                    </div>
                @empty
                    <div class="bg-white rounded-xl border border-slate-200 p-6 text-center text-sm text-slate-500">
                        Belum ada catatan internal.
                    </div>
                @endforelse
            </div>

            @if(auth()->user()->hasPermission('candidates.notes.manage'))
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">Tambah Catatan Internal</h3>
                    <form method="POST" action="{{ route('app.candidates.notes.store', $candidate) }}" class="space-y-3 text-sm">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Kategori</label>
                            <select name="note_category" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                                <option value="general">Umum</option>
                                <option value="screening">Screening</option>
                                <option value="sensitive">Sensitif</option>
                                <option value="compliance">Kepatuhan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Visibilitas (Tidak tampil di Portal Kandidat)</label>
                            <select name="visibility" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                                <option value="staff_internal">Internal Staf</option>
                                <option value="restricted_manager">Khusus Manager & Super Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Isi Catatan</label>
                            <textarea name="content" rows="4" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 rounded-lg bg-slate-900 text-white font-medium">Simpan Catatan</button>
                    </form>
                </div>
            @endif
        </div>
    @endif

    {{-- TAB: RIWAYAT STATUS --}}
    @if($activeTab === 'history')
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Dari Status</th>
                        <th class="px-4 py-3">Ke Status</th>
                        <th class="px-4 py-3">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($candidate->statusHistories as $hist)
                        <tr>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $hist->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $hist->fromStatus?->name ?? '—' }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $hist->toStatus?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $hist->reason ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
