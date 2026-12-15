@extends('layouts.app')

@section('title', 'Tambah Staf')
@section('header', 'Tambah Pengguna Staf Baru')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('app.admin.users.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Cabang Penugasan</label>
                <select name="branch_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                            {{ $branch->name }} ({{ $branch->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Role / Hak Akses</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($roles as $role)
                        @if($role->name !== 'super_admin' || auth()->user()->hasRole('super_admin'))
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 text-sm hover:bg-slate-50">
                                <input type="checkbox" name="role_ids[]" value="{{ $role->id }}"
                                       @checked(in_array($role->id, old('role_ids', [])))
                                       class="rounded border-slate-300 text-indigo-600">
                                <span>
                                    <span class="font-medium text-slate-800">{{ $role->display_name }}</span>
                                    <span class="block text-xs text-slate-500">Scope: {{ $role->scope }}</span>
                                </span>
                            </label>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('app.admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500">Simpan Staf</button>
            </div>
        </form>
    </div>
@endsection
