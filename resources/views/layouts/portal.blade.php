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
        <header class="bg-maroon-950 border-b border-gold-400/20 text-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-gold-300 to-gold-500 text-maroon-950 font-bold text-sm">OA</span>
                        <div>
                            <div class="text-sm font-semibold text-white">Portal Kandidat</div>
                            <div class="text-xs text-gold-300">Omna Agency</div>
                        </div>
                    </div>

                    <nav class="hidden sm:flex items-center gap-1 text-sm">
                        <a href="{{ route('portal.dashboard') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.dashboard') ? 'bg-maroon-800 text-gold-300 font-medium' : 'text-maroon-100 hover:bg-maroon-900' }}">
                            Beranda
                        </a>
                        <a href="{{ route('portal.profile.edit') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.profile.*') ? 'bg-maroon-800 text-gold-300 font-medium' : 'text-maroon-100 hover:bg-maroon-900' }}">
                            Profil Saya
                        </a>
                        <a href="{{ route('portal.documents.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.documents.*') ? 'bg-maroon-800 text-gold-300 font-medium' : 'text-maroon-100 hover:bg-maroon-900' }}">
                            Dokumen Saya
                        </a>
                        <a href="{{ route('portal.applications.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.applications.*') ? 'bg-maroon-800 text-gold-300 font-medium' : 'text-maroon-100 hover:bg-maroon-900' }}">
                            Lowongan &amp; Lamaran
                        </a>
                        <a href="{{ route('portal.invoices.index') }}"
                           class="px-3 py-1.5 rounded-lg {{ request()->routeIs('portal.invoices.*') ? 'bg-maroon-800 text-gold-300 font-medium' : 'text-maroon-100 hover:bg-maroon-900' }}">
                            Tagihan Saya
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden sm:inline text-maroon-100">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('portal.logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-gold-300/30 text-gold-200 hover:bg-maroon-900 text-xs font-medium">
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
