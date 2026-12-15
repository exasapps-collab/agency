@extends('layouts.app')

@section('title', 'Agency Partner')
@section('header', 'Manajemen Agency Partner / Manning Agency')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Partner</th>
                        <th class="px-4 py-3">Jenis & Negara</th>
                        <th class="px-4 py-3">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($partners as $partner)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $partner->name }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $partner->code }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ str_replace('_', ' ', strtoupper($partner->partner_type)) }}</div>
                                <div class="text-slate-500">{{ $partner->country?->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $partner->verification_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $partner->verification_status }}
                                </span>
                                @if(auth()->user()->hasPermission('employers.verify') && $partner->verification_status !== 'verified')
                                    <form method="POST" action="{{ route('app.partners.verify', $partner) }}" class="mt-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="verification_status" value="verified">
                                        <button type="submit" class="text-[11px] font-semibold text-indigo-600 hover:underline">Verifikasi →</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada data agency partner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $partners->links() }}</div>
        </div>

        @if(auth()->user()->hasPermission('employers.manage'))
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Tambah Agency Partner</h3>
                <form method="POST" action="{{ route('app.partners.store') }}" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Kode Partner</label>
                        <input type="text" name="code" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Nama Partner</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Tipe</label>
                            <select name="partner_type" required class="mt-1 block w-full rounded-lg border border-slate-300 px-2 py-2 bg-white text-xs">
                                <option value="manning_agency">Manning Agency</option>
                                <option value="recruiting_partner">Recruiting Partner</option>
                                <option value="training_partner">Training Partner</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Negara</label>
                            <select name="country_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-2 py-2 bg-white text-xs">
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">Simpan Partner</button>
                </form>
            </div>
        @endif
    </div>
@endsection
