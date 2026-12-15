@extends('layouts.guest')

@section('title', 'Login Portal Kandidat')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Masuk Portal Kandidat</h2>
    <p class="text-xs text-slate-500 mb-6">Pantau status lamaran, lengkapi profil, dan unggah dokumen Anda.</p>

    <form method="POST" action="{{ route('portal.login.attempt') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        </div>

        <button type="submit" class="w-full rounded-lg bg-maroon-900 px-4 py-2.5 text-sm font-semibold text-gold-200 hover:bg-maroon-800 transition">
            Masuk Portal Kandidat
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200 text-center text-xs text-slate-500 space-y-2">
        <div>
            Belum punya akun kandidat?
            <a href="{{ route('portal.register') }}" class="font-semibold text-maroon-800 hover:text-gold-700">Daftar Sekarang</a>
        </div>
        <div>
            Staf internal agensi?
            <a href="{{ route('login') }}" class="font-medium text-slate-700 hover:underline">Login Staf</a>
        </div>
    </div>
@endsection
