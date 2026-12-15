@extends('layouts.guest')

@section('title', 'Login Staf')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Masuk Back-Office Staf</h2>
    <p class="text-xs text-slate-500 mb-6">Gunakan akun staf internal Omna Agency Anda.</p>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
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

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full rounded-lg bg-maroon-900 px-4 py-2.5 text-sm font-semibold text-gold-200 hover:bg-maroon-800 transition">
            Masuk sebagai Staf
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200 text-center text-xs text-slate-500">
        Calon pekerja / kandidat?
        <a href="{{ route('portal.login') }}" class="font-semibold text-maroon-800 hover:text-gold-700">
            Masuk Portal Kandidat
        </a>
        atau
        <a href="{{ route('portal.register') }}" class="font-semibold text-maroon-800 hover:text-gold-700">
            Daftar Baru
        </a>
    </div>
@endsection
