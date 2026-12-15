@extends('layouts.app')

@section('title', 'Pipeline Seleksi')
@section('header', 'Pipeline Rekrutmen & Aplikasi Kandidat')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kandidat</th>
                    <th class="px-4 py-3">Lowongan & Employer</th>
                    <th class="px-4 py-3">Tahap</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($applications as $app)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $app->candidate->full_name }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $app->candidate->registration_number }} · {{ $app->candidate->branch?->code }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-800">{{ $app->jobOrder->title }}</div>
                            <div class="text-xs text-slate-500">{{ $app->jobOrder->code }} · {{ $app->jobOrder->employer?->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $app->currentStage?->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ in_array($app->status, ['offered', 'accepted']) ? 'bg-emerald-50 text-emerald-700' : ($app->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-indigo-50 text-indigo-700') }}">
                                {{ $app->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('app.applications.show', $app) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada aplikasi kandidat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
@endsection
