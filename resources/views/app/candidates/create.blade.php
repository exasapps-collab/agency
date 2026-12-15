@extends('layouts.app')

@section('title', 'Pendaftaran Kandidat Baru')
@section('header', 'Daftarkan Kandidat Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('app.candidates.store') }}" class="space-y-4">
            @csrf

            @if(auth()->user()->hasGlobalAccess())
                <div>
                    <label class="block text-sm font-medium text-slate-700">Cabang Pendaftaran</label>
                    <select name="branch_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', auth()->user()->branch_id) == $branch->id)>
                                {{ $branch->name }} ({{ $branch->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap (sesuai identitas)</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nomor Identitas / KTP (dienkripsi)</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                    <select name="gender" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">-- Pilih --</option>
                        <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                        <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
                        <option value="other" @selected(old('gender') === 'other')>Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Kewarganegaraan</label>
                    <select name="nationality_country_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" @selected(old('nationality_country_id', $countries->firstWhere('iso_code_2', 'ID')?->id) == $country->id)>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Telepon Utama / WhatsApp</label>
                    <input type="text" name="phone_primary" value="{{ old('phone_primary') }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jalur Penempatan</label>
                    <select name="placement_track_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($tracks as $track)
                            <option value="{{ $track->id }}" @selected(old('placement_track_id') == $track->id)>{{ $track->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Posisi Diminati</label>
                    <select name="preferred_position_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">-- Belum Ditentukan --</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" @selected(old('preferred_position_id') == $pos->id)>
                                {{ $pos->name }} ({{ $pos->department?->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Sumber Informasi / Referensi</label>
                    <input type="text" name="referral_source" value="{{ old('referral_source') }}" placeholder="Instagram, Alumni, Walk-in..."
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                <label class="flex items-start gap-2.5 text-xs text-slate-700">
                    <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent', true))
                           class="mt-0.5 rounded border-slate-300 text-indigo-600">
                    <span>Kandidat telah menandatangani / menyetujui formulir persetujuan pemrosesan data pribadi (v1.0-2026).</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('app.candidates.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500">
                    Simpan & Terbitkan Nomor Registrasi
                </button>
            </div>
        </form>
    </div>
@endsection
