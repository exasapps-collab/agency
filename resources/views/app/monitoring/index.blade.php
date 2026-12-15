@extends('layouts.app')

@section('title', 'Monitoring Pasca-Penempatan')
@section('header', 'Monitoring Pasca-Penempatan, Keluhan & Repatriasi')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Riwayat Check-In Terbaru</h3>
                @forelse($checkins as $ck)
                    <div class="border-b border-slate-100 py-2 text-sm flex justify-between">
                        <div>
                            <span class="font-medium text-slate-900">{{ $ck->placement->candidate->full_name }}</span>
                            <span class="text-xs text-slate-500">({{ $ck->checkin_type }}) — {{ $ck->worker_status_summary }}</span>
                        </div>
                        <span class="text-xs text-slate-400">{{ $ck->checkin_date->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada check-in tercatat.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-slate-900">Laporan Kendala / Keluhan</h3>
                    @if(!$canViewConfidential)
                        <span class="text-xs text-amber-700">Keluhan rahasia disembunyikan sesuai hak akses</span>
                    @endif
                </div>
                @forelse($issues as $issue)
                    <div class="p-3 rounded-lg border border-slate-200 mb-2 text-sm">
                        <div class="flex justify-between text-xs">
                            <span class="font-semibold">{{ $issue->placement->candidate->full_name }} · {{ strtoupper($issue->issue_category) }}</span>
                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700">{{ strtoupper($issue->severity) }}</span>
                        </div>
                        <p class="text-xs text-slate-700 mt-1">{{ $issue->description }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Tidak ada laporan kendala yang dapat ditampilkan.</p>
                @endforelse
            </div>
        </div>

        @if(auth()->user()->hasPermission('monitoring.manage'))
            <div class="space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase text-slate-700 mb-3">Catat Check-In Berkala</h3>
                    <form method="POST" action="{{ route('app.monitoring.checkins.store') }}" class="space-y-2 text-xs">
                        @csrf
                        <select name="placement_id" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                            @foreach($placements as $pl)
                                <option value="{{ $pl->id }}">{{ $pl->candidate->full_name }} ({{ $pl->employer?->name }})</option>
                            @endforeach
                        </select>
                        <input type="date" name="checkin_date" value="{{ now()->toDateString() }}" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5">
                        <select name="checkin_type" class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                            <option value="arrival_confirmation">Konfirmasi Kedatangan</option>
                            <option value="start_work_confirmation">Konfirmasi Mulai Kerja</option>
                            <option value="periodic_checkin">Check-In Berkala</option>
                            <option value="contract_review">Review Kontrak</option>
                        </select>
                        <input type="text" name="worker_status_summary" placeholder="Ringkasan kondisi pekerja" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5">
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-indigo-600 text-white font-medium">Simpan Check-In</button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase text-slate-700 mb-3">Catat Laporan Keluhan / Kendala</h3>
                    <form method="POST" action="{{ route('app.monitoring.issues.store') }}" class="space-y-2 text-xs">
                        @csrf
                        <select name="placement_id" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                            @foreach($placements as $pl)
                                <option value="{{ $pl->id }}">{{ $pl->candidate->full_name }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="reported_date" value="{{ now()->toDateString() }}" required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5">
                        <div class="grid grid-cols-2 gap-2">
                            <select name="issue_category" class="rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                                <option value="welfare">Kesejahteraan</option>
                                <option value="contract">Kontrak</option>
                                <option value="medical">Medis</option>
                                <option value="employer_dispute">Perselisihan</option>
                                <option value="immigration">Imigrasi</option>
                            </select>
                            <select name="severity" class="rounded-lg border border-slate-300 px-2 py-1.5 bg-white">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                        <textarea name="description" rows="2" placeholder="Deskripsi kendala..." required class="block w-full rounded-lg border border-slate-300 px-2 py-1.5"></textarea>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_confidential" value="1" checked> Bersifat Rahasia (Akses Terbatas)</label>
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-rose-600 text-white font-medium">Simpan Laporan</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
