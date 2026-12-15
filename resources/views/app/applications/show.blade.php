@extends('layouts.app')

@section('title', 'Detail Seleksi')
@section('header', 'Proses Seleksi Aplikasi Kandidat')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="text-xs font-mono text-indigo-700 font-semibold">
                    {{ $application->candidate->registration_number }} · {{ $application->jobOrder->code }}
                </div>
                <h1 class="mt-1 text-xl font-bold text-slate-900">{{ $application->candidate->full_name }}</h1>
                <div class="text-xs text-slate-500 mt-1">
                    Melamar: <strong>{{ $application->jobOrder->title }}</strong> ({{ $application->jobOrder->employer?->name }})
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-500">Tahap: <strong>{{ $application->currentStage?->name }}</strong></div>
                <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                    {{ $application->statusLabel() }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Jadwal Interview, Assessment, Keputusan, Riwayat --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Jadwal Interview ({{ $application->interviews->count() }})</h3>
                @forelse($application->interviews as $iv)
                    <div class="border-l-2 border-indigo-300 pl-3 mb-3 text-sm">
                        <div class="font-medium">{{ strtoupper($iv->interview_type) }} — {{ $iv->scheduled_at->format('d/m/Y H:i') }}</div>
                        <div class="text-xs text-slate-500">Pewawancara: {{ $iv->interviewer_name }} · {{ $iv->location_or_link ?? '-' }}</div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada jadwal interview.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Hasil Assessment & Tes ({{ $application->assessments->count() }})</h3>
                @forelse($application->assessments as $as)
                    <div class="border-l-2 border-emerald-300 pl-3 mb-3 text-sm">
                        <div class="font-medium">{{ strtoupper($as->assessment_type) }} — Hasil: {{ strtoupper($as->result) }} ({{ $as->score }}/{{ $as->max_score }})</div>
                        <div class="text-xs text-slate-500">Penilai: {{ $as->evaluator_name }} · {{ $as->notes }}</div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada hasil assessment.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Keputusan Seleksi & Riwayat Tahapan</h3>
                @foreach($application->selectionDecisions as $dec)
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 mb-3 text-sm">
                        <div class="font-semibold">Keputusan: {{ strtoupper($dec->decision) }}</div>
                        <div class="text-xs text-slate-600 mt-1">{{ $dec->reason }}</div>
                        <div class="text-[11px] text-slate-400 mt-1">Oleh {{ $dec->decider?->name }} · {{ $dec->decided_at->format('d/m/Y H:i') }}</div>
                    </div>
                @endforeach

                <div class="mt-4 space-y-2 text-xs text-slate-600">
                    @foreach($application->stageHistories as $h)
                        <div class="flex justify-between border-b border-slate-100 pb-1">
                            <span>{{ $h->toStage?->name }} ({{ $h->to_status }}) — {{ $h->notes }}</span>
                            <span class="text-slate-400">{{ $h->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Aksi Rekrutmen --}}
        @if(auth()->user()->hasPermission('recruitment.manage'))
            <div class="space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 mb-3">Jadwalkan Interview</h3>
                    <form method="POST" action="{{ route('app.applications.interviews.store', $application) }}" class="space-y-2 text-xs">
                        @csrf
                        <select name="interview_type" class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
                            <option value="internal">Interview Internal</option>
                            <option value="employer">Interview Employer</option>
                            <option value="partner">Interview Partner</option>
                            <option value="technical">Tes Teknis</option>
                        </select>
                        <input type="datetime-local" name="scheduled_at" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="text" name="interviewer_name" placeholder="Nama Pewawancara" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="text" name="location_or_link" placeholder="Lokasi / Link Meeting" class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-slate-900 text-white font-medium">Simpan Jadwal</button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 mb-3">Catat Hasil Assessment</h3>
                    <form method="POST" action="{{ route('app.applications.assessments.store', $application) }}" class="space-y-2 text-xs">
                        @csrf
                        <select name="assessment_type" class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
                            <option value="language">Tes Bahasa (Inggris/Lainnya)</option>
                            <option value="competency">Tes Kompetensi</option>
                            <option value="medical_pre_screen">Pre-Screen Medical</option>
                            <option value="psychotest">Psikotes</option>
                        </select>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" step="0.01" name="score" placeholder="Skor" class="rounded-lg border border-slate-300 px-2 py-1.5">
                            <input type="number" step="0.01" name="max_score" placeholder="Maks (100)" value="100" class="rounded-lg border border-slate-300 px-2 py-1.5">
                        </div>
                        <select name="result" class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
                            <option value="pass">Lulus (Pass)</option>
                            <option value="conditional">Bersyarat</option>
                            <option value="fail">Tidak Lulus (Fail)</option>
                        </select>
                        <input type="text" name="evaluator_name" placeholder="Nama Penilai" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-indigo-600 text-white font-medium">Simpan Penilaian</button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 mb-3">Keputusan Akhir Seleksi</h3>
                    <form method="POST" action="{{ route('app.applications.decisions.store', $application) }}" class="space-y-2 text-xs">
                        @csrf
                        <select name="decision" class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
                            <option value="passed">LOLOS SELEKSI (Passed)</option>
                            <option value="waitlisted">CADANGAN (Waitlisted)</option>
                            <option value="rejected">TIDAK LOLOS (Rejected)</option>
                        </select>
                        <textarea name="reason" rows="3" placeholder="Alasan keputusan seleksi (wajib)..." required class="block w-full rounded-lg border border-slate-300 px-2.5 py-1.5"></textarea>
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-emerald-600 text-white font-medium">Tetapkan Keputusan</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
