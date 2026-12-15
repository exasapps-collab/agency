@extends('layouts.app')

@section('title', 'Kantor Cabang')
@section('header', 'Manajemen Kantor Cabang')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Cabang</th>
                        <th class="px-4 py-3">Kota</th>
                        <th class="px-4 py-3">Staf</th>
                        <th class="px-4 py-3">Kandidat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($branches as $branch)
                        <tr>
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $branch->code }}</td>
                            <td class="px-4 py-3">
                                {{ $branch->name }}
                                @if($branch->is_headquarters)
                                    <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-indigo-50 text-indigo-700">Pusat</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $branch->city ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $branch->users_count }}</td>
                            <td class="px-4 py-3">{{ $branch->candidates_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $branches->links() }}</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
            <h3 class="text-sm font-semibold text-slate-900 mb-4">Tambah Cabang Baru</h3>
            <form method="POST" action="{{ route('app.admin.branches.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700">Kode Cabang (mis. BDG, MKS)</label>
                    <input type="text" name="code" value="{{ old('code') }}" maxlength="16" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 uppercase">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Nama Cabang</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Kota</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                    Simpan Cabang
                </button>
            </form>
        </div>
    </div>
@endsection
