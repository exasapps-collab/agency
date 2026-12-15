<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Omna Agency — International Cruise Ship & Hospitality Recruitment</title>
    <meta name="description" content="Agensi rekrutmen dan penempatan tenaga kerja internasional profesional untuk jalur Kapal Pesiar (Cruise Ship) dan Perhotelan (Hospitality).">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 font-sans antialiased selection:bg-amber-200 selection:text-slate-950" x-data="{ mobileMenu: false }">

    {{-- Top Navigation --}}
    <header class="fixed top-0 inset-x-0 z-50 bg-slate-950/85 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-300 via-amber-500 to-amber-600 text-slate-950 font-bold text-sm flex items-center justify-center shadow-lg shadow-amber-500/20">
                    OA
                </div>
                <div>
                    <div class="text-base font-semibold tracking-wide text-white">OMNA AGENCY</div>
                    <div class="text-[11px] uppercase tracking-[0.2em] text-amber-300/90">Cruise & Hospitality</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm text-slate-300">
                <a href="#jalur" class="hover:text-amber-300 transition">Jalur Karir</a>
                <a href="#lowongan" class="hover:text-amber-300 transition">Lowongan</a>
                <a href="#proses" class="hover:text-amber-300 transition">Alur Proses</a>
                <a href="#cabang" class="hover:text-amber-300 transition">Jaringan Cabang</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->isCandidate())
                        <a href="{{ route('portal.dashboard') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-slate-950 text-sm font-semibold hover:bg-amber-300 transition">
                            Portal Saya
                        </a>
                    @else
                        <a href="{{ route('app.dashboard') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-slate-950 text-sm font-semibold hover:bg-amber-300 transition">
                            Dashboard Staf
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-xs font-medium text-slate-400 hover:text-white transition px-2">
                        Staf
                    </a>
                    <a href="{{ route('portal.login') }}" class="px-4 py-2 rounded-lg border border-white/20 text-white text-sm font-medium hover:bg-white/10 transition">
                        Masuk Portal
                    </a>
                    <a href="{{ route('portal.register') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 text-sm font-semibold hover:from-amber-300 hover:to-amber-400 shadow-md shadow-amber-500/20 transition">
                        Daftar Kandidat
                    </a>
                @endauth
            </div>

            <button type="button" @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg text-slate-300 hover:bg-white/10">
                <span class="sr-only">Menu</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak class="md:hidden bg-slate-950 border-b border-white/10 px-4 py-4 space-y-2 text-sm text-slate-200">
            <a href="#jalur" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Jalur Karir</a>
            <a href="#lowongan" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Lowongan</a>
            <a href="#proses" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Alur Proses</a>
            <a href="#cabang" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Jaringan Cabang</a>
            <div class="pt-3 border-t border-white/10 flex flex-col gap-2">
                <a href="{{ route('portal.register') }}" class="text-center px-4 py-2.5 rounded-lg bg-amber-400 text-slate-950 font-semibold">Daftar Kandidat</a>
                <a href="{{ route('portal.login') }}" class="text-center px-4 py-2 rounded-lg border border-white/20 text-white">Masuk Portal Kandidat</a>
                <a href="{{ route('login') }}" class="text-center px-4 py-2 text-xs text-slate-400">Login Back-Office Staf</a>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-24 lg:pt-44 lg:pb-32 overflow-hidden bg-slate-950 text-white">
        {{-- Subtle Maritime Glow & Compass Geometry --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -right-24 w-[36rem] h-[36rem] rounded-full bg-amber-500/10 blur-3xl"></div>
            <div class="absolute bottom-0 -left-24 w-[34rem] h-[34rem] rounded-full bg-sky-500/10 blur-3xl"></div>
            <svg class="absolute right-8 top-28 w-96 h-96 text-white/[0.03] hidden lg:block" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="95" stroke="currentColor" stroke-width="1"/>
                <circle cx="100" cy="100" r="68" stroke="currentColor" stroke-width="0.75" stroke-dasharray="4 4"/>
                <path d="M100 5L112 88L195 100L112 112L100 195L88 112L5 100L88 88L100 5Z" stroke="currentColor" stroke-width="1"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-amber-400/30 text-amber-300 text-xs font-medium tracking-wider uppercase mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    International Maritime & Hospitality Recruitment
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1] text-white">
                    Wujudkan Karir Global di
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-400 to-amber-200">
                        Kapal Pesiar
                    </span>
                    &amp; Perhotelan Berkelas Dunia
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                    Omna Agency mendampingi calon pekerja profesional dari pendaftaran, seleksi, verifikasi dokumen privat, pelatihan, hingga keberangkatan dan pemantauan masa kontrak secara transparan dan terstruktur.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a href="{{ route('portal.register') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 font-semibold text-sm hover:from-amber-300 hover:to-amber-400 shadow-lg shadow-amber-500/20 transition">
                        Mulai Pendaftaran Kandidat
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#lowongan"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl border border-white/20 bg-white/5 text-white font-medium text-sm hover:bg-white/10 transition">
                        Jelajahi Lowongan Terbuka
                    </a>
                </div>
            </div>

            {{-- Trust Metrics Strip --}}
            <div class="mt-16 grid grid-cols-2 lg:grid-cols-4 gap-4 pt-8 border-t border-white/10">
                <div class="p-4 rounded-xl bg-white/[0.03] border border-white/10">
                    <div class="text-2xl font-bold text-amber-300">2 Jalur</div>
                    <div class="mt-1 text-xs text-slate-400">Cruise Ship &amp; Hospitality Internasional</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.03] border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ $branches->count() }} Cabang</div>
                    <div class="mt-1 text-xs text-slate-400">Layanan Rekrutmen Multi-Cabang</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.03] border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ $openJobsCount > 0 ? $openJobsCount.'+' : 'Aktif' }}</div>
                    <div class="mt-1 text-xs text-slate-400">Lowongan Terverifikasi Employer</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.03] border border-white/10">
                    <div class="text-2xl font-bold text-emerald-300">100%</div>
                    <div class="mt-1 text-xs text-slate-400">Dokumen Privat &amp; Proses Beraudit</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Two Signature Career Pathways --}}
    <section id="jalur" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Jalur Penempatan Spesialis</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                    Standar Khusus untuk Setiap Industri
                </h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base">
                    Setiap jalur memiliki persyaratan dokumen, pelatihan, dan tahapan pra-keberangkatan yang dirancang spesifik mengikuti standar employer internasional.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Cruise Ship Card --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-950 text-white p-8 sm:p-10 shadow-xl">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-sky-500/15 rounded-full blur-2xl -mr-12 -mt-12"></div>
                    <div class="relative">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sky-500/15 text-sky-300 border border-sky-400/20">
                            Jalur 01 · Maritim
                        </span>
                        <h3 class="mt-4 text-2xl font-bold text-white">Cruise Ship (Kapal Pesiar)</h3>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Penempatan awak kapal pesiar internasional pada berbagai cruise line terkemuka dengan pengelolaan jadwal <em>joining</em>, pelabuhan embarkasi, dan rotasi kontrak.
                        </p>

                        <ul class="mt-6 space-y-2.5 text-sm text-slate-200">
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-400 mt-0.5">✦</span>
                                <span>Departemen Galley/Culinary, Food &amp; Beverage, Bar, Housekeeping, dan Deck Support.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-400 mt-0.5">✦</span>
                                <span>Panduan verifikasi Paspor, Buku Pelaut, STCW/BST, Medical Maritim, dan Visa Kru.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-400 mt-0.5">✦</span>
                                <span>Pemantauan status <em>sign-on</em>, <em>onboard</em>, perpanjangan kontrak, hingga <em>sign-off</em>.</span>
                            </li>
                        </ul>

                        <div class="mt-8">
                            <a href="{{ route('portal.register') }}" class="inline-flex items-center text-sm font-semibold text-amber-300 hover:text-amber-200">
                                Daftar Jalur Cruise Ship →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Hospitality Card --}}
                <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-8 sm:p-10 shadow-sm">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-amber-400/10 rounded-full blur-2xl -mr-12 -mt-12"></div>
                    <div class="relative">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            Jalur 02 · Darat &amp; Resort
                        </span>
                        <h3 class="mt-4 text-2xl font-bold text-slate-950">Hospitality (Hotel, Resort &amp; Restoran)</h3>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                            Penempatan profesional di hotel bintang lima, luxury resort, vila, spa, dan restoran kelas internasional di Timur Tengah, Asia, Maldives, hingga Eropa.
                        </p>

                        <ul class="mt-6 space-y-2.5 text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-600 mt-0.5">✦</span>
                                <span>Departemen Front Office, Housekeeping, F&amp;B Service, Kitchen, Engineering, dan Spa.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-600 mt-0.5">✦</span>
                                <span>Verifikasi kualifikasi profesi, bahasa, medical check-up, dan visa kerja negara tujuan.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-amber-600 mt-0.5">✦</span>
                                <span>Orientasi kerja, konfirmasi kedatangan &amp; mulai kerja, serta pendampingan berkala.</span>
                            </li>
                        </ul>

                        <div class="mt-8">
                            <a href="{{ route('portal.register') }}" class="inline-flex items-center text-sm font-semibold text-slate-900 hover:text-amber-700">
                                Daftar Jalur Hospitality →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Open Job Orders Section --}}
    <section id="lowongan" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Kesempatan Terbuka</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                        Lowongan Terbaru
                    </h2>
                </div>
                <a href="{{ route('portal.register') }}" class="text-sm font-semibold text-slate-900 hover:text-amber-700">
                    Daftar untuk Melamar →
                </a>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($openJobOrders as $jo)
                    <div class="group rounded-2xl border border-slate-200 p-6 hover:border-amber-400 hover:shadow-lg transition flex flex-col justify-between bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $jo->placementTrack?->code === 'cruise_ship' ? 'bg-sky-50 text-sky-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $jo->placementTrack?->name }}
                                </span>
                                <span class="text-xs font-mono text-slate-400">{{ $jo->code }}</span>
                            </div>
                            <h3 class="mt-4 text-lg font-bold text-slate-950 group-hover:text-amber-700 transition">
                                {{ $jo->title }}
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $jo->jobPosition?->name }} · {{ $jo->country?->name }}
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                                <span>Kontrak: <strong>{{ $jo->contract_duration_months ?? '-' }} bln</strong></span>
                                @if($jo->salary_min)
                                    <span>{{ $jo->currency?->code }} {{ number_format($jo->salary_min, 0) }}{{ $jo->salary_max ? '–'.number_format($jo->salary_max, 0) : '' }}</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ auth()->check() && auth()->user()->isCandidate() ? route('portal.applications.index') : route('portal.register') }}"
                           class="mt-6 block text-center py-2.5 rounded-xl bg-slate-950 text-white text-xs font-semibold hover:bg-amber-500 hover:text-slate-950 transition">
                            Lamar Posisi Ini
                        </a>
                    </div>
                @empty
                    @foreach([
                        ['track' => 'Cruise Ship', 'badge' => 'bg-sky-50 text-sky-800', 'title' => 'Assistant Waiter & Bar Crew', 'meta' => 'Food & Beverage · International Cruises', 'dur' => '8–9 bulan'],
                        ['track' => 'Cruise Ship', 'badge' => 'bg-sky-50 text-sky-800', 'title' => 'Commis Chef & Galley Team', 'meta' => 'Culinary / Galley · European & Caribbean Routes', 'dur' => '8 bulan'],
                        ['track' => 'Hospitality', 'badge' => 'bg-amber-50 text-amber-800', 'title' => 'Front Office & Luxury Resort Attendant', 'meta' => '5-Star Hotel & Resort · UAE & Maldives', 'dur' => '24 bulan'],
                    ] as $sample)
                        <div class="rounded-2xl border border-slate-200 p-6 bg-slate-50/50 flex flex-col justify-between">
                            <div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sample['badge'] }}">{{ $sample['track'] }}</span>
                                <h3 class="mt-4 text-lg font-bold text-slate-950">{{ $sample['title'] }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $sample['meta'] }}</p>
                                <div class="mt-4 pt-4 border-t border-slate-200/70 text-xs text-slate-600">
                                    Estimasi kontrak: <strong>{{ $sample['dur'] }}</strong>
                                </div>
                            </div>
                            <a href="{{ route('portal.register') }}"
                               class="mt-6 block text-center py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-amber-500 hover:text-slate-950 transition">
                                Daftar Talent Pool
                            </a>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- Operational Process Steps --}}
    <section id="proses" class="py-24 bg-slate-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-400">Alur Operasional Transparan</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-white">
                    4 Tahap Menuju Keberangkatan Anda
                </h2>
            </div>

            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['no' => '01', 'title' => 'Registrasi & Profil', 'desc' => 'Daftar mandiri melalui Portal Kandidat, pilih cabang terdekat, dan dapatkan nomor registrasi unik.'],
                    ['no' => '02', 'title' => 'Seleksi & Interview', 'desc' => 'Ikuti screening administrasi, tes bahasa/kompetensi, serta interview internal dan employer resmi.'],
                    ['no' => '03', 'title' => 'Dokumen & Pelatihan', 'desc' => 'Unggah dokumen ke penyimpanan privat terenkripsi, verifikasi berkas, medical, dan sertifikasi wajib.'],
                    ['no' => '04', 'title' => 'Kontrak & Berangkat', 'desc' => 'Penandatanganan kontrak, pre-departure briefing, jadwal keberangkatan, serta monitoring masa kerja.'],
                ] as $step)
                    <div class="p-6 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="text-3xl font-bold font-mono text-amber-400">{{ $step['no'] }}</div>
                        <h3 class="mt-4 text-lg font-semibold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-300 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Multi-Branch Network --}}
    <section id="cabang" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Jaringan Kantor</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                    Kantor Cabang Omna Agency
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">
                    Pilih cabang terdekat saat mendaftar untuk pendampingan dokumen, interview, dan persiapan keberangkatan.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($branches as $branch)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-950 text-amber-300">
                                {{ $branch->code }}
                            </span>
                            @if($branch->is_headquarters)
                                <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full">Pusat</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-base font-bold text-slate-950">{{ $branch->name }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $branch->city ?? 'Indonesia' }}</p>
                        @if($branch->phone)
                            <p class="mt-3 text-xs text-slate-600">{{ $branch->phone }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-10 sm:p-14 text-center text-white relative overflow-hidden shadow-2xl">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(251,191,36,0.18),transparent_50%)]"></div>
                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">Siap Memulai Perjalanan Karir Internasional Anda?</h2>
                    <p class="mt-4 text-sm sm:text-base text-slate-300 max-w-xl mx-auto">
                        Buat akun Portal Kandidat Anda sekarang untuk mendapatkan nomor registrasi resmi dan mulai melengkapi berkas secara aman.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('portal.register') }}"
                           class="px-8 py-3.5 rounded-xl bg-amber-400 text-slate-950 font-semibold text-sm hover:bg-amber-300 transition">
                            Daftar Kandidat Sekarang
                        </a>
                        <a href="{{ route('portal.login') }}"
                           class="px-8 py-3.5 rounded-xl border border-white/20 text-white font-medium text-sm hover:bg-white/10 transition">
                            Masuk Portal Kandidat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-950 text-slate-400 border-t border-white/10 py-12 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="font-semibold text-white tracking-wide">OMNA AGENCY</span>
                <span class="mx-2">·</span>
                <span>International Cruise Ship &amp; Hospitality Recruitment</span>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('portal.register') }}" class="hover:text-amber-300 transition">Pendaftaran</a>
                <a href="{{ route('portal.login') }}" class="hover:text-amber-300 transition">Portal Kandidat</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Back-Office Staf</a>
            </div>
        </div>
    </footer>
</body>
</html>
