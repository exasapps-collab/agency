<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Omna Agency Back-Office</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-full flex">
        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-slate-900 text-slate-200">
            <div class="flex items-center h-16 px-6 border-b border-slate-800">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-500 text-white font-bold text-sm mr-3">OA</span>
                <div>
                    <div class="text-sm font-semibold text-white">Omna Agency</div>
                    <div class="text-xs text-slate-400">Back-Office Operasional</div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
                <a href="{{ route('app.dashboard') }}"
                   class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.dashboard') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                @if(auth()->user()->hasPermission('users.manage') || auth()->user()->hasPermission('roles.manage') || auth()->user()->hasPermission('audit_logs.view'))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Administrasi
                    </div>

                    @if(auth()->user()->hasPermission('users.manage'))
                        <a href="{{ route('app.admin.users.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.admin.users.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pengguna Staf
                        </a>
                        <a href="{{ route('app.admin.branches.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.admin.branches.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Kantor Cabang
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('roles.manage'))
                        <a href="{{ route('app.admin.roles.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.admin.roles.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Role & Hak Akses
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('audit_logs.view'))
                        <a href="{{ route('app.admin.audit-logs.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.admin.audit-logs.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Audit Log
                        </a>
                    @endif
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs">
                <div class="font-medium text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-slate-400 truncate">
                    {{ auth()->user()->branch?->name ?? 'Lintas Cabang' }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-1.5 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="sticky top-0 z-10 h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="lg:hidden p-2 rounded-md text-slate-500 hover:bg-slate-100" @click="sidebarOpen = !sidebarOpen">
                        <span class="sr-only">Buka menu</span>
                        ☰
                    </button>
                    <h2 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h2>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-500">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-medium">
                        {{ auth()->user()->hasGlobalAccess() ? 'Akses Global (Lintas Cabang)' : 'Cabang: '.(auth()->user()->branch?->code ?? '-') }}
                    </span>
                </div>
            </header>

            {{-- Mobile Nav Drawer --}}
            <div x-show="sidebarOpen" x-cloak class="lg:hidden bg-slate-900 text-slate-200 px-4 py-3 space-y-1 text-sm">
                <a href="{{ route('app.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">Dashboard</a>
                @if(auth()->user()->hasPermission('users.manage'))
                    <a href="{{ route('app.admin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">Pengguna Staf</a>
                    <a href="{{ route('app.admin.branches.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">Kantor Cabang</a>
                @endif
                @if(auth()->user()->hasPermission('roles.manage'))
                    <a href="{{ route('app.admin.roles.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">Role & Hak Akses</a>
                @endif
                @if(auth()->user()->hasPermission('audit_logs.view'))
                    <a href="{{ route('app.admin.audit-logs.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">Audit Log</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-slate-800 text-slate-200">Keluar</button>
                </form>
            </div>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
