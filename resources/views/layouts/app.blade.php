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
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-maroon-950 text-maroon-100">
            <div class="flex items-center h-16 px-6 border-b border-gold-400/15">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-gold-300 to-gold-500 text-maroon-950 font-bold text-sm mr-3">OA</span>
                <div>
                    <div class="text-sm font-semibold text-white">Omna Agency</div>
                    <div class="text-xs text-gold-300/90">Back-Office Operasional</div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
                <a href="{{ route('app.dashboard') }}"
                   class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.dashboard') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                @if(auth()->user()->hasPermission('candidates.view'))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Kandidat & Dokumen
                    </div>
                    <a href="{{ route('app.candidates.index') }}"
                       class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.candidates.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Data Kandidat
                    </a>
                @endif

                @if(auth()->user()->hasPermission('documents.view'))
                    <a href="{{ route('app.documents.queue') }}"
                       class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.documents.queue') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Antrean Verifikasi Dokumen
                    </a>
                    <a href="{{ route('app.documents.expiring') }}"
                       class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.documents.expiring') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dokumen Kedaluwarsa
                    </a>
                @endif

                @if(auth()->user()->hasPermission('master.manage'))
                    <a href="{{ route('app.master.document-rules.index') }}"
                       class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.master.document-rules.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Aturan Persyaratan Dokumen
                    </a>
                @endif

                @if(auth()->user()->hasPermission('employers.view') || auth()->user()->hasPermission('job_orders.view') || auth()->user()->hasPermission('recruitment.view'))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Rekrutmen & Lowongan
                    </div>

                    @if(auth()->user()->hasPermission('employers.view'))
                        <a href="{{ route('app.employers.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.employers.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Employer (Cruise & Hotel)
                        </a>
                        <a href="{{ route('app.partners.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.partners.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Agency Partner
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('job_orders.view'))
                        <a href="{{ route('app.job-orders.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.job-orders.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Lowongan / Job Order
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('recruitment.view'))
                        <a href="{{ route('app.applications.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.applications.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pipeline Seleksi
                        </a>
                    @endif
                @endif

                @if(auth()->user()->hasPermission('trainings.view') || auth()->user()->hasPermission('placements.view') || auth()->user()->hasPermission('departures.override.approve'))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Pelatihan & Penempatan
                    </div>

                    @if(auth()->user()->hasPermission('trainings.view'))
                        <a href="{{ route('app.trainings.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.trainings.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pelatihan & Sertifikasi
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('placements.view'))
                        <a href="{{ route('app.placements.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.placements.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Penempatan & Keberangkatan
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('departures.override.approve'))
                        <a href="{{ route('app.approvals.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.approvals.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pusat Persetujuan (Override)
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('monitoring.view'))
                        <a href="{{ route('app.monitoring.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.monitoring.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Monitoring Pasca-Penempatan
                        </a>
                    @endif
                @endif

                @if(auth()->user()->hasPermission('finance.view') || auth()->user()->hasPermission('finance.approve') || auth()->user()->hasPermission('reports.view'))
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Keuangan & Laporan
                    </div>

                    @if(auth()->user()->hasPermission('finance.view'))
                        <a href="{{ route('app.finance.invoices') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.finance.invoices*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Invoice & Pembayaran
                        </a>
                        <a href="{{ route('app.finance.expenses') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.finance.expenses*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pengeluaran Operasional
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('finance.approve'))
                        <a href="{{ route('app.finance.approvals') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.finance.approvals*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Persetujuan Keuangan
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('reports.view'))
                        <a href="{{ route('app.reports.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg {{ request()->routeIs('app.reports.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Laporan & Ekspor
                        </a>
                    @endif
                @endif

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

            <div class="p-4 border-t border-gold-400/15 text-xs">
                <div class="font-medium text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-gold-300/80 truncate">
                    {{ auth()->user()->branch?->name ?? 'Lintas Cabang' }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-1.5 rounded-md bg-maroon-900 hover:bg-maroon-800 text-gold-200 transition">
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
