@extends('layouts.guest')

@section('title', 'Pendaftaran Kandidat Baru')
@section('card_width', 'sm:max-w-lg')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Pendaftaran Mandiri Kandidat</h2>
    <p class="text-xs text-slate-500 mb-6">Nomor registrasi unik akan otomatis diterbitkan setelah pendaftaran.</p>

    <form method="POST" action="{{ route('portal.register.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="full_name" class="block text-sm font-medium text-slate-700">Nama Lengkap (sesuai identitas)</label>
            <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required
                   class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
            <div>
                <label for="phone_primary" class="block text-sm font-medium text-slate-700">Nomor Telepon / WhatsApp</label>
                <input id="phone_primary" name="phone_primary" type="text" value="{{ old('phone_primary') }}" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="branch_id" class="block text-sm font-medium text-slate-700">Cabang Pendaftaran</label>
                <select id="branch_id" name="branch_id" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                            {{ $branch->name }} ({{ $branch->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="placement_track_id" class="block text-sm font-medium text-slate-700">Jalur Penempatan</label>
                <select id="placement_track_id" name="placement_track_id" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">-- Pilih Jalur --</option>
                    @foreach($tracks as $track)
                        <option value="{{ $track->id }}" @selected(old('placement_track_id') == $track->id)>
                            {{ $track->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="nationality_country_id" class="block text-sm font-medium text-slate-700">Kewarganegaraan</label>
            <select id="nationality_country_id" name="nationality_country_id" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" @selected(old('nationality_country_id', $countries->firstWhere('iso_code_2', 'ID')?->id) == $country->id)>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
        </div>

        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
            <label class="flex items-start gap-2.5 text-xs text-slate-700">
                <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent')) required
                       class="mt-0.5 rounded border-slate-300 text-indigo-600">
                <span>
                    Saya menyetujui <strong>Pemberitahuan Privasi Data (v1.0-2026)</strong> dan memberikan izin kepada Omna Agency untuk memproses data pribadi dan dokumen saya guna keperluan seleksi, verifikasi, dan penempatan kerja.
                </span>
            </label>
        </div>

        <button type="submit" class="w-full rounded-lg bg-maroon-900 px-4 py-2.5 text-sm font-semibold text-gold-200 hover:bg-maroon-800 transition">
            Daftar & Terbitkan Nomor Registrasi
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-slate-200 text-center text-xs text-slate-500">
        Sudah memiliki akun?
        <a href="{{ route('portal.login') }}" class="font-semibold text-maroon-800 hover:text-gold-700">Masuk Portal Kandidat</a>
    </div>
@endsection
