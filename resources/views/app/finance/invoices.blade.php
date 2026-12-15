@extends('layouts.app')

@section('title', 'Invoice & Pembayaran')
@section('header', 'Keuangan: Invoice (Kandidat & Employer/Partner) & Cicilan')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="flex gap-2 text-xs">
                <a href="{{ route('app.finance.invoices') }}" class="px-3 py-1.5 rounded-lg border {{ !request('bill_to_type') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Semua</a>
                <a href="{{ route('app.finance.invoices', ['bill_to_type' => 'candidate']) }}" class="px-3 py-1.5 rounded-lg border {{ request('bill_to_type') === 'candidate' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-300' }}">Tagihan Kandidat</a>
                <a href="{{ route('app.finance.invoices', ['bill_to_type' => 'employer']) }}" class="px-3 py-1.5 rounded-lg border {{ request('bill_to_type') === 'employer' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-300' }}">Tagihan Employer</a>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">No. Invoice & Pihak</th>
                            <th class="px-4 py-3">Total / Terbayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($invoices as $inv)
                            <tr x-data="{ openPay: false, openVoid: false }">
                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs font-semibold text-indigo-700">{{ $inv->invoice_number }}</div>
                                    <div class="font-medium text-slate-900">
                                        {{ $inv->bill_to_type === 'candidate' ? $inv->candidate?->full_name : $inv->employer?->name }}
                                    </div>
                                    <div class="text-xs text-slate-500">Tipe: {{ $inv->bill_to_type }} · Jatuh tempo: {{ $inv->due_date->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-semibold text-slate-900">{{ $inv->currency?->code }} {{ number_format($inv->total_amount, 2) }}</div>
                                    <div class="text-emerald-700">Bayar: {{ number_format($inv->paid_amount, 2) }}</div>
                                    <div class="text-rose-600">Sisa: {{ number_format($inv->remainingAmount(), 2) }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($inv->status === 'voided' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                        {{ strtoupper($inv->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-xs space-x-2">
                                    @if(auth()->user()->hasPermission('finance.manage') && !in_array($inv->status, ['paid', 'voided']))
                                        <button type="button" @click="openPay = !openPay" class="font-semibold text-emerald-700 hover:underline">+ Bayar</button>
                                        <button type="button" @click="openVoid = !openVoid" class="font-semibold text-rose-600 hover:underline">Ajukan Void</button>

                                        <div x-show="openPay" x-cloak class="mt-2 p-3 rounded-lg bg-slate-50 border border-slate-200 text-left">
                                            <form method="POST" action="{{ route('app.finance.invoices.payments.store', $inv) }}" class="space-y-2">
                                                @csrf
                                                <input type="number" step="0.01" name="amount" placeholder="Nominal bayar" required class="block w-full rounded border border-slate-300 px-2 py-1">
                                                <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="block w-full rounded border border-slate-300 px-2 py-1">
                                                <select name="payment_method" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">
                                                    <option value="bank_transfer">Transfer Bank</option>
                                                    <option value="cash">Tunai</option>
                                                    <option value="virtual_account">Virtual Account</option>
                                                </select>
                                                <input type="text" name="transaction_reference" placeholder="Referensi transfer" class="block w-full rounded border border-slate-300 px-2 py-1">
                                                <button type="submit" class="px-3 py-1 rounded bg-emerald-600 text-white font-medium">Simpan Pembayaran</button>
                                            </form>
                                        </div>

                                        <div x-show="openVoid" x-cloak class="mt-2 p-3 rounded-lg bg-rose-50 border border-rose-200 text-left">
                                            <form method="POST" action="{{ route('app.finance.invoices.void-request', $inv) }}" class="space-y-2">
                                                @csrf
                                                <input type="text" name="reason" placeholder="Alasan void (wajib persetujuan Manager)..." required class="block w-full rounded border border-rose-300 px-2 py-1 bg-white">
                                                <button type="submit" class="px-3 py-1 rounded bg-rose-600 text-white font-medium">Kirim Pengajuan Void</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada invoice.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $invoices->links() }}</div>
            </div>
        </div>

        @if(auth()->user()->hasPermission('finance.manage'))
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit" x-data="{ billTo: 'candidate' }">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Terbitkan Invoice Baru</h3>
                <form method="POST" action="{{ route('app.finance.invoices.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-medium text-slate-700">Skema Penagihan</label>
                        <select name="bill_to_type" x-model="billTo" class="mt-1 block w-full rounded-lg border border-slate-300 px-2.5 py-2 bg-white">
                            <option value="candidate">Tagihan ke Kandidat</option>
                            <option value="employer">Tagihan ke Employer</option>
                        </select>
                    </div>
                    <div x-show="billTo === 'candidate'">
                        <label class="block font-medium text-slate-700">Kandidat</label>
                        <select name="candidate_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-2.5 py-2 bg-white">
                            <option value="">-- Pilih Kandidat --</option>
                            @foreach($candidates as $c)
                                <option value="{{ $c->id }}">{{ $c->registration_number }} — {{ $c->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div x-show="billTo === 'employer'" x-cloak>
                        <label class="block font-medium text-slate-700">Employer</label>
                        <select name="employer_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-2.5 py-2 bg-white">
                            <option value="">-- Pilih Employer --</option>
                            @foreach($employers as $e)
                                <option value="{{ $e->id }}">{{ $e->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700">Komponen Biaya</label>
                        <select name="fee_type_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-2.5 py-2 bg-white">
                            @foreach($feeTypes as $ft)<option value="{{ $ft->id }}">{{ $ft->name }}</option>@endforeach
                        </select>
                    </div>
                    <input type="text" name="description" placeholder="Deskripsi tagihan" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-2">
                    <input type="text" name="policy_reference" placeholder="Dasar kebijakan / persetujuan biaya" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-2">
                    <div class="grid grid-cols-2 gap-2">
                        <select name="currency_id" class="rounded-lg border border-slate-300 px-2 py-2 bg-white">
                            @foreach($currencies as $cur)<option value="{{ $cur->id }}">{{ $cur->code }}</option>@endforeach
                        </select>
                        <input type="number" step="0.01" name="unit_price" placeholder="Nominal" required class="rounded-lg border border-slate-300 px-2.5 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" name="issue_date" value="{{ now()->toDateString() }}" required class="rounded-lg border border-slate-300 px-2 py-1.5">
                        <input type="date" name="due_date" value="{{ now()->addDays(14)->toDateString() }}" required class="rounded-lg border border-slate-300 px-2 py-1.5">
                    </div>
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">Terbitkan Invoice</button>
                </form>
            </div>
        @endif
    </div>
@endsection
