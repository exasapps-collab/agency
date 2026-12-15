@extends('layouts.portal')

@section('title', 'Tagihan Saya')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-6">Tagihan & Riwayat Pembayaran Saya</h1>

    <div class="space-y-4">
        @forelse($invoices as $inv)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <div class="font-mono text-xs font-semibold text-indigo-700">{{ $inv->invoice_number }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">Terbit: {{ $inv->issue_date->format('d/m/Y') }} · Jatuh Tempo: {{ $inv->due_date->format('d/m/Y') }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ strtoupper($inv->status) }}
                    </span>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-3 text-xs bg-slate-50 p-3 rounded-lg">
                    <div>Total: <strong>{{ $inv->currency?->code }} {{ number_format($inv->total_amount, 2) }}</strong></div>
                    <div class="text-emerald-700">Terbayar: <strong>{{ number_format($inv->paid_amount, 2) }}</strong></div>
                    <div class="text-rose-700">Sisa: <strong>{{ number_format($inv->remainingAmount(), 2) }}</strong></div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Tidak ada tagihan atas nama Anda saat ini.
            </div>
        @endforelse
    </div>
@endsection
