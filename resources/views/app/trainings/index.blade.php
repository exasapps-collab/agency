@extends('layouts.app')

@section('title', 'Pelatihan & Sertifikasi')
@section('header', 'Manajemen Pelatihan & Sertifikasi')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
                <div class="p-4 border-b border-slate-200 font-semibold text-sm text-slate-900">Katalog Pelatihan</div>
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kode & Judul</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Jalur</th>
                            <th class="px-4 py-3">Sesi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($trainings as $tr)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">{{ $tr->title }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $tr->code }} · {{ $tr->provider_name ?? 'Internal Agensi' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded-full {{ $tr->training_category === 'internal_agency' ? 'bg-slate-100 text-slate-700' : 'bg-indigo-50 text-indigo-700' }}">
                                        {{ $tr->training_category === 'internal_agency' ? 'Internal Agensi' : 'Sertifikasi Resmi' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $tr->placementTrack?->name ?? 'Semua Jalur' }}</td>
                                <td class="px-4 py-3 text-xs">{{ $tr->sessions_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada katalog pelatihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(auth()->user()->hasPermission('trainings.manage'))
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Tambah Katalog Pelatihan</h3>
                <form method="POST" action="{{ route('app.trainings.store') }}" class="space-y-3 text-sm">
                    @csrf
                    <input type="text" name="code" placeholder="Kode (mis. TRN-ENG01)" required class="block w-full rounded-lg border border-slate-300 px-3 py-2 uppercase">
                    <input type="text" name="title" placeholder="Judul Pelatihan" required class="block w-full rounded-lg border border-slate-300 px-3 py-2">
                    <select name="training_category" class="block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="internal_agency">Pelatihan Internal Agensi</option>
                        <option value="external_certification">Sertifikasi Resmi Lembaga Berwenang</option>
                    </select>
                    <select name="placement_track_id" class="block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="">Semua Jalur</option>
                        @foreach($tracks as $track)
                            <option value="{{ $track->id }}">{{ $track->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="provider_name" placeholder="Lembaga / Instruktur" class="block w-full rounded-lg border border-slate-300 px-3 py-2">
                    <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">Simpan Pelatihan</button>
                </form>
            </div>
        @endif
    </div>
@endsection
