<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Kandidat') — Omna Agency</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800">
    <div class="min-h-full flex flex-col">
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white font-bold text-sm">OA</span>
                        <div>
                            <div class="text-sm font-semibold text-slate-900">Portal Kandidat</div>
                            <div class="text-xs text-slate-500">Omna Agency</div>
                        </div>
                    </div>

                    <nav class="hidden sm:flex items-center gap-1 text-sm">
                        <a href="{{ route('portal.dashboard') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.dashboard') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                            Beranda
                        </a>
                        <a href="{{ route('portal.profile.edit') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.profile.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                            Profil Saya
                        </a>
                        <a href="{{ route('portal.documents.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.documents.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                            Dokumen Saya
                        </a>
                        <a href="{{ route('portal.applications.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.applications.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                            Lowongan & Lamaran
                        </a>
                        <a href="{{ route('portal.invoices.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.invoices.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                            Tagihan Saya
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden sm:inline text-slate-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('portal.logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-medium">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
