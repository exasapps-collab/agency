@extends('layouts.app')

@section('title', 'Pusat Persetujuan')
@section('header', 'Pusat Persetujuan (Override Keberangkatan & Persetujuan Kritis)')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Jenis Pengajuan</th>
                    <th class="px-4 py-3">Pemohon & Cabang</th>
                    <th class="px-4 py-3">Alasan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Keputusan Manager</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($approvals as $ap)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-700">{{ $ap->request_type }} #{{ $ap->approvable_id }}</td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-medium text-slate-900">{{ $ap->requester?->name }}</div>
                            <div class="text-slate-500">{{ $ap->branch?->code }} · {{ $ap->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700 max-w-xs">{{ $ap->reason }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $ap->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($ap->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ strtoupper($ap->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($ap->status === 'pending')
                                <form method="POST" action="{{ route('app.approvals.decide', $ap) }}" class="inline-flex items-center gap-1.5 text-xs">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="notes" placeholder="Catatan keputusan..." required class="rounded border border-slate-300 px-2 py-1 w-40">
                                    <button type="submit" name="decision" value="approved" class="px-2.5 py-1 rounded bg-emerald-600 text-white font-medium">Setujui</button>
                                    <button type="submit" name="decision" value="rejected" class="px-2.5 py-1 rounded bg-rose-600 text-white font-medium">Tolak</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pengajuan persetujuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $approvals->links() }}</div>
@endsection
