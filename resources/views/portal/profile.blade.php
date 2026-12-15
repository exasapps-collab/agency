@extends('layouts.portal')

@section('title', 'Profil Saya')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-6">Lengkapi Profil & Riwayat Anda</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Biodata Utama --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Biodata Pribadi</h2>
            <form method="POST" action="{{ route('portal.profile.update') }}" class="space-y-3 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $candidate->full_name) }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Tempat Lahir</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place', $candidate->birth_place) }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $candidate->birth_date?->format('Y-m-d')) }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Jenis Kelamin</label>
                        <select name="gender" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                            <option value="">-- Pilih --</option>
                            <option value="male" @selected(old('gender', $candidate->gender) === 'male')>Laki-laki</option>
                            <option value="female" @selected(old('gender', $candidate->gender) === 'female')>Perempuan</option>
                            <option value="other" @selected(old('gender', $candidate->gender) === 'other')>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Telepon / WhatsApp</label>
                        <input type="text" name="phone_primary" value="{{ old('phone_primary', $candidate->phone_primary) }}" required
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Nomor KTP / Identitas (Saat ini: {{ $candidate->national_id_masked ?? 'Belum diisi' }})</label>
                    <input type="text" name="national_id" placeholder="Isi untuk menambahkan / memperbarui"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Posisi yang Diminati</label>
                    <select name="preferred_position_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="">-- Pilih Posisi --</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" @selected(old('preferred_position_id', $candidate->preferred_position_id) == $pos->id)>
                                {{ $pos->name }} ({{ $pos->department?->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                    Simpan Biodata
                </button>
            </form>
        </div>

        {{-- Pendidikan & Kontak Darurat --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-sm font-semibold text-slate-900 mb-3">Riwayat Pendidikan</h2>
                @foreach($candidate->educations as $edu)
                    <div class="text-xs border-b border-slate-100 py-2">
                        <strong>{{ $edu->level }}</strong> — {{ $edu->institution_name }} ({{ $edu->start_year }}–{{ $edu->end_year }})
                    </div>
                @endforeach
                <form method="POST" action="{{ route('portal.profile.educations.store') }}" class="mt-3 space-y-2 text-xs">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="level" placeholder="Jenjang (SMK/D3/S1)" required class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="text" name="institution_name" placeholder="Nama Sekolah/Kampus" required class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="major" placeholder="Jurusan" class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="number" name="start_year" placeholder="Thn Masuk" class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="number" name="end_year" placeholder="Thn Lulus" class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                    </div>
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white font-medium">+ Tambah Pendidikan</button>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-sm font-semibold text-slate-900 mb-3">Kontak Darurat</h2>
                @foreach($candidate->emergencyContacts as $ec)
                    <div class="text-xs border-b border-slate-100 py-2">
                        <strong>{{ $ec->name }}</strong> ({{ $ec->relationship }}) — {{ $ec->phone }}
                    </div>
                @endforeach
                <form method="POST" action="{{ route('portal.profile.emergency-contacts.store') }}" class="mt-3 space-y-2 text-xs">
                    @csrf
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="name" placeholder="Nama" required class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="text" name="relationship" placeholder="Hubungan" required class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                        <input type="text" name="phone" placeholder="Telepon" required class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                    </div>
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white font-medium">+ Tambah Kontak Darurat</button>
                </form>
            </div>
        </div>
    </div>
@endsection
