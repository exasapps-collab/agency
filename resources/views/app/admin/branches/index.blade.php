@extends('layouts.app')

@section('title', 'Kantor Cabang')
@section('header', 'Manajemen Kantor Cabang')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kode & Cabang</th>
                        <th class="px-4 py-3">Alamat & Kontak</th>
                        <th class="px-4 py-3">Staf / Kandidat</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($branches as $branch)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3 align-top">
                                <span class="font-mono font-semibold text-maroon-900">{{ $branch->code }}</span>
                                <div class="font-medium text-slate-900">
                                    {{ $branch->name }}
                                    @if($branch->is_headquarters)
                                        <span class="ml-1 px-2 py-0.5 text-[11px] rounded-full bg-gold-100 text-gold-800">Pusat</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">{{ $branch->city ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 align-top space-y-1">
                                <div>{{ $branch->address ?? '-' }}</div>
                                <div class="text-slate-800 font-medium">{{ $branch->phone ?? '-' }}</div>
                                <div class="text-maroon-800">{{ $branch->email ?? '-' }}</div>

                                <div x-show="editing" x-cloak class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-200">
                                    <form method="POST" action="{{ route('app.admin.branches.update', $branch) }}" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $branch->name }}" required placeholder="Nama Cabang" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">
                                        <input type="text" name="city" value="{{ $branch->city }}" placeholder="Kota" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">
                                        <input type="text" name="phone" value="{{ $branch->phone }}" placeholder="No. Telepon" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">
                                        <input type="email" name="email" value="{{ $branch->email }}" placeholder="Email Cabang" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">
                                        <textarea name="address" rows="2" placeholder="Alamat Lengkap" class="block w-full rounded border border-slate-300 px-2 py-1 bg-white">{{ $branch->address }}</textarea>
                                        <button type="submit" class="px-3 py-1 rounded bg-maroon-900 text-gold-200 font-medium">Simpan Perubahan</button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs align-top whitespace-nowrap">
                                {{ $branch->users_count }} staf · {{ $branch->candidates_count }} kandidat
                            </td>
                            <td class="px-4 py-3 text-right align-top">
                                <button type="button" @click="editing = !editing" class="text-xs font-semibold text-maroon-800 hover:underline">
                                    <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                </button>
                            </td>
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
                    <label class="block text-xs font-medium text-slate-700">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+62 ..."
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Email Cabang</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="cabang@omna-agency.example"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-maroon-900 text-gold-200 font-medium hover:bg-maroon-800">
                    Simpan Cabang
                </button>
            </form>
        </div>
    </div>
@endsection
