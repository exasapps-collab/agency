@extends('layouts.app')

@section('title', 'Persetujuan Keuangan')
@section('header', 'Persetujuan Keuangan (Void / Refund)')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tipe & ID</th>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">Alasan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Keputusan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($approvals as $ap)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $ap->approvable_type }} #{{ $ap->approvable_id }}</td>
                        <td class="px-4 py-3 text-xs">{{ $ap->requester?->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ $ap->reason }}</td>
                        <td class="px-4 py-3 text-xs font-semibold">{{ strtoupper($ap->status) }}</td>
                        <td class="px-4 py-3 text-right">
                            @if($ap->status === 'pending')
                                <form method="POST" action="{{ route('app.finance.approvals.decide', $ap) }}" class="inline-flex gap-1.5 text-xs">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="notes" placeholder="Catatan Manager..." required class="rounded border border-slate-300 px-2 py-1">
                                    <button type="submit" name="decision" value="approved" class="px-2.5 py-1 rounded bg-emerald-600 text-white">Setujui</button>
                                    <button type="submit" name="decision" value="rejected" class="px-2.5 py-1 rounded bg-rose-600 text-white">Tolak</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Diproses oleh {{ $ap->decider?->name }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada pengajuan persetujuan keuangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $approvals->links() }}</div>
@endsection
