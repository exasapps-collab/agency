@extends('layouts.portal')

@section('title', 'Beranda Portal Kandidat')

@section('content')
    @if($candidate)
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Nomor Registrasi Anda</div>
                    <div class="mt-1 text-2xl font-bold font-mono text-indigo-700">{{ $candidate->registration_number }}</div>
                    <div class="mt-1 text-sm text-slate-600">
                        {{ $candidate->full_name }} · Cabang {{ $candidate->branch?->name }}
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        Status: {{ $candidate->status?->name }}
                    </span>
                    <div class="mt-1 text-xs text-slate-500">
                        Jalur: <strong>{{ $candidate->placementTrack?->name }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900">Status Persetujuan Privasi Data</h3>
                @if($latestConsent)
                    <p class="mt-2 text-sm text-emerald-700">
                        Disetujui ({{ $latestConsent->privacy_policy_version }}) pada {{ $latestConsent->consented_at->format('d/m/Y H:i') }}.
                    </p>
                @else
                    <p class="mt-2 text-sm text-amber-700">Persetujuan privasi data belum tercatat.</p>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900">Langkah Berikutnya</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Modul kelengkapan profil dan unggah dokumen mandiri akan segera tersedia pada Tahap 5.2.
                </p>
            </div>
        </div>
    @else
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-sm text-amber-800">
            Data profil kandidat Anda belum terhubung. Silakan hubungi cabang pendaftaran.
        </div>
    @endif
@endsection
