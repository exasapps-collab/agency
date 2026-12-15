@extends('layouts.app')

@section('title', 'Buat Job Order')
@section('header', 'Buat Lowongan / Job Order Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('app.job-orders.store') }}" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700">Jalur Penempatan</label>
                    <select name="placement_track_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($tracks as $track)
                            <option value="{{ $track->id }}">{{ $track->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Employer</label>
                    <select name="employer_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($employers as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->verification_status }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Judul Lowongan</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="mis. Assistant Waiter — European Itinerary 2026"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700">Negara Penempatan</label>
                    <select name="country_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Departemen</label>
                    <select name="department_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->placementTrack?->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Posisi</label>
                    <select name="job_position_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700">Kuota Dibutuhkan</label>
                    <input type="number" name="quota_needed" value="{{ old('quota_needed', 5) }}" min="1" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Mata Uang</label>
                    <select name="currency_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        @foreach($currencies as $cur)
                            <option value="{{ $cur->id }}">{{ $cur->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Gaji Min</label>
                    <input type="number" step="0.01" name="salary_min" value="{{ old('salary_min') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Gaji Maks</label>
                    <input type="number" step="0.01" name="salary_max" value="{{ old('salary_max') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700">Durasi Kontrak (Bulan)</label>
                    <input type="number" name="contract_duration_months" value="{{ old('contract_duration_months', 9) }}" min="1"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Batas Lamaran</label>
                    <input type="date" name="application_deadline" value="{{ old('application_deadline') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Status</label>
                    <select name="status" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                        <option value="open">OPEN (Dibuka)</option>
                        <option value="draft">DRAFT</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('app.job-orders.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">Simpan Job Order</button>
            </div>
        </form>
    </div>
@endsection
