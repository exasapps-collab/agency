@extends('layouts.app')

@section('title', $jobOrder->code)
@section('header', 'Detail Lowongan / Job Order')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-mono text-xs font-semibold px-2.5 py-0.5 rounded bg-indigo-50 text-indigo-700">{{ $jobOrder->code }}</span>
                <span class="ml-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ strtoupper($jobOrder->status) }}</span>
                <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $jobOrder->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $jobOrder->employer?->name }} · {{ $jobOrder->placementTrack?->name }} · {{ $jobOrder->jobPosition?->name }} · {{ $jobOrder->country?->name }}
                </p>
            </div>
            <div class="text-right text-sm">
                <div class="font-semibold text-slate-900">Kuota: {{ $jobOrder->quota_filled }} / {{ $jobOrder->quota_needed }}</div>
                <div class="text-xs text-slate-500">Durasi: {{ $jobOrder->contract_duration_months ?? '-' }} bulan</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Pelamar --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                <div class="p-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Pelamar ({{ $jobOrder->applications->count() }})</h3>
                </div>
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kandidat</th>
                            <th class="px-4 py-3">Tahap Saat Ini</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($jobOrder->applications as $app)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">{{ $app->candidate->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $app->candidate->registration_number }} · {{ $app->candidate->branch?->code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $app->currentStage?->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-800">{{ $app->statusLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('app.applications.show', $app) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Proses →</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pelamar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Persyaratan Lowongan --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Persyaratan Lowongan</h3>
                <ul class="list-disc pl-5 text-sm text-slate-700 space-y-1 mb-4">
                    @forelse($jobOrder->requirements as $req)
                        <li>
                            <span class="font-medium uppercase text-xs text-slate-500">[{{ $req->requirement_type }}]</span>
                            {{ $req->description }}
                            @if($req->is_mandatory)<span class="text-rose-600 text-xs font-semibold">(Wajib)</span>@endif
                        </li>
                    @empty
                        <li class="list-none text-xs text-slate-400">Belum ada persyaratan tercatat.</li>
                    @endforelse
                </ul>

                @if(auth()->user()->hasPermission('job_orders.manage'))
                    <form method="POST" action="{{ route('app.job-orders.requirements.store', $jobOrder) }}" class="flex flex-wrap gap-2 text-xs">
                        @csrf
                        <select name="requirement_type" class="rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                            <option value="experience">Pengalaman</option>
                            <option value="language">Bahasa</option>
                            <option value="education">Pendidikan</option>
                            <option value="certification">Sertifikasi</option>
                            <option value="skill">Keahlian</option>
                            <option value="other">Lainnya</option>
                        </select>
                        <input type="text" name="description" placeholder="Deskripsi persyaratan..." required class="flex-1 rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white font-medium">+ Tambah Syarat</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Daftarkan Kandidat ke Lowongan --}}
        @if(auth()->user()->hasPermission('recruitment.manage') && $jobOrder->status === 'open')
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Daftarkan Kandidat ke Lowongan Ini</h3>
                <form method="POST" action="{{ route('app.applications.store') }}" class="space-y-3 text-sm">
                    @csrf
                    <input type="hidden" name="job_order_id" value="{{ $jobOrder->id }}">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Pilih Kandidat ({{ $jobOrder->placementTrack?->name }})</label>
                        <select name="candidate_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                            <option value="">-- Pilih Kandidat --</option>
                            @foreach($availableCandidates as $cand)
                                <option value="{{ $cand->id }}">{{ $cand->registration_number }} — {{ $cand->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                        Daftarkan ke Seleksi
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
