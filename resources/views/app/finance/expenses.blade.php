@extends('layouts.app')

@section('title', 'Pengeluaran Operasional')
@section('header', 'Pengeluaran Operasional Agensi (Terpisah dari Tagihan Kandidat)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nomor & Tanggal</th>
                        <th class="px-4 py-3">Kategori & Deskripsi</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($expenses as $exp)
                        <tr>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-mono font-semibold text-slate-900">{{ $exp->expense_number }}</div>
                                <div class="text-slate-500">{{ $exp->expense_date->format('d/m/Y') }} · {{ $exp->branch?->code }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $exp->expense_category }}</div>
                                <div class="text-xs text-slate-500">{{ $exp->description }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">
                                {{ $exp->currency?->code }} {{ number_format($exp->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada pengeluaran operasional tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $expenses->links() }}</div>
        </div>

        @if(auth()->user()->hasPermission('finance.manage'))
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Catat Pengeluaran Operasional</h3>
                <form method="POST" action="{{ route('app.finance.expenses.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="expense_category" placeholder="Kategori (Sewa, Marketing, Operasional)" required class="block w-full rounded-lg border border-slate-300 px-3 py-2">
                    <input type="text" name="description" placeholder="Deskripsi pengeluaran" required class="block w-full rounded-lg border border-slate-300 px-3 py-2">
                    <div class="grid grid-cols-2 gap-2">
                        <select name="currency_id" class="rounded-lg border border-slate-300 px-2 py-2 bg-white">
                            @foreach($currencies as $cur)<option value="{{ $cur->id }}">{{ $cur->code }}</option>@endforeach
                        </select>
                        <input type="number" step="0.01" name="amount" placeholder="Nominal" required class="rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="block w-full rounded-lg border border-slate-300 px-3 py-2">
                    <select name="payment_method" class="block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="bank_transfer">Transfer Bank</option>
                        <option value="cash">Tunai</option>
                    </select>
                    <button type="submit" class="w-full py-2 rounded-lg bg-slate-900 text-white font-medium">Simpan Pengeluaran</button>
                </form>
            </div>
        @endif
    </div>
@endsection
