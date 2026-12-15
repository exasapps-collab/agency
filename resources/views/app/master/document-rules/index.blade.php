@extends('layouts.app')

@section('title', 'Aturan Persyaratan Dokumen')
@section('header', 'Aturan Persyaratan Dokumen (Cruise Ship & Hospitality)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Jalur</th>
                        <th class="px-4 py-3">Jenis Dokumen</th>
                        <th class="px-4 py-3">Cakupan</th>
                        <th class="px-4 py-3">Min. Masa Berlaku</th>
                        <th class="px-4 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($rules as $rule)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $rule->placementTrack?->name }}</td>
                            <td class="px-4 py-3">
                                {{ $rule->documentType?->name }}
                                @if($rule->is_mandatory)
                                    <span class="ml-1 text-xs text-rose-600 font-semibold">Wajib</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                {{ $rule->jobPosition?->name ?? 'Semua Posisi' }} · {{ $rule->country?->name ?? 'Semua Negara' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                {{ $rule->min_validity_days_before_departure ? $rule->min_validity_days_before_departure.' hari' : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('app.master.document-rules.toggle', $rule) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium {{ $rule->is_active ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $rules->links() }}</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-fit">
            <h3 class="text-sm font-semibold text-slate-900 mb-3">Tambah Aturan Dokumen</h3>
            <form method="POST" action="{{ route('app.master.document-rules.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700">Jalur Penempatan</label>
                    <select name="placement_track_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($tracks as $track)
                            <option value="{{ $track->id }}">{{ $track->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Jenis Dokumen</label>
                    <select name="document_type_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($documentTypes as $dt)
                            <option value="{{ $dt->id }}">{{ $dt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Khusus Posisi (Opsional)</label>
                    <select name="job_position_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="">Semua Posisi</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Khusus Negara Tujuan (Opsional)</label>
                    <select name="country_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="">Semua Negara</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Min. Masa Berlaku Sebelum Berangkat (Hari)</label>
                    <input type="number" name="min_validity_days_before_departure" min="0" placeholder="mis. 180"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_mandatory" value="1" checked class="rounded border-slate-300 text-indigo-600">
                    <span>Dokumen Wajib</span>
                </label>
                <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">
                    Simpan Aturan
                </button>
            </form>
        </div>
    </div>
@endsection
