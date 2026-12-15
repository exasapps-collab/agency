<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Omna Agency — International Cruise Ship & Hospitality Recruitment</title>
    <meta name="description" content="Agensi rekrutmen dan penempatan tenaga kerja internasional profesional untuk jalur Kapal Pesiar (Cruise Ship) dan Perhotelan (Hospitality).">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 font-sans antialiased selection:bg-gold-200 selection:text-maroon-950" x-data="{ mobileMenu: false }">

    {{-- Top Navigation --}}
    <header class="fixed top-0 inset-x-0 z-50 bg-maroon-950/90 backdrop-blur-md border-b border-gold-400/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-300 via-gold-400 to-gold-600 text-maroon-950 font-bold text-sm flex items-center justify-center shadow-lg shadow-gold-500/20">
                    OA
                </div>
                <div>
                    <div class="text-base font-semibold tracking-wide text-white">OMNA AGENCY</div>
                    <div class="text-[11px] uppercase tracking-[0.2em] text-gold-300">Cruise &amp; Hospitality</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm text-maroon-100/90">
                <a href="#jalur" class="hover:text-gold-300 transition">Jalur Karir</a>
                <a href="#lowongan" class="hover:text-gold-300 transition">Lowongan</a>
                <a href="#proses" class="hover:text-gold-300 transition">Alur Proses</a>
                <a href="#cabang" class="hover:text-gold-300 transition">Jaringan Cabang</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->isCandidate())
                        <a href="{{ route('portal.dashboard') }}" class="px-4 py-2 rounded-lg bg-gold-400 text-maroon-950 text-sm font-semibold hover:bg-gold-300 transition">
                            Portal Saya
                        </a>
                    @else
                        <a href="{{ route('app.dashboard') }}" class="px-4 py-2 rounded-lg bg-gold-400 text-maroon-950 text-sm font-semibold hover:bg-gold-300 transition">
                            Dashboard Staf
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-xs font-medium text-maroon-200/80 hover:text-gold-300 transition px-2">
                        Staf
                    </a>
                    <a href="{{ route('portal.login') }}" class="px-4 py-2 rounded-lg border border-gold-300/30 text-white text-sm font-medium hover:bg-white/10 transition">
                        Masuk Portal
                    </a>
                    <a href="{{ route('portal.register') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-gold-300 via-gold-400 to-gold-500 text-maroon-950 text-sm font-semibold hover:from-gold-200 hover:to-gold-400 shadow-md shadow-gold-500/20 transition">
                        Daftar Kandidat
                    </a>
                @endauth
            </div>

            <button type="button" @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg text-maroon-100 hover:bg-white/10">
                <span class="sr-only">Menu</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak class="md:hidden bg-maroon-950 border-b border-gold-400/15 px-4 py-4 space-y-2 text-sm text-maroon-100">
            <a href="#jalur" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Jalur Karir</a>
            <a href="#lowongan" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Lowongan</a>
            <a href="#proses" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Alur Proses</a>
            <a href="#cabang" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg hover:bg-white/5">Jaringan Cabang</a>
            <div class="pt-3 border-t border-white/10 flex flex-col gap-2">
                <a href="{{ route('portal.register') }}" class="text-center px-4 py-2.5 rounded-lg bg-gold-400 text-maroon-950 font-semibold">Daftar Kandidat</a>
                <a href="{{ route('portal.login') }}" class="text-center px-4 py-2.5 rounded-lg border border-gold-300/30 text-white">Masuk Portal Kandidat</a>
                <a href="{{ route('login') }}" class="text-center px-4 py-2 text-xs text-maroon-200/80">Login Back-Office Staf</a>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-24 lg:pt-44 lg:pb-32 overflow-hidden bg-gradient-to-br from-maroon-950 via-maroon-900 to-maroon-950 text-white">
        {{-- Subtle Royal Maroon & Gold Glow + Compass Geometry --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -right-24 w-[36rem] h-[36rem] rounded-full bg-gold-400/15 blur-3xl"></div>
            <div class="absolute bottom-0 -left-24 w-[34rem] h-[34rem] rounded-full bg-maroon-600/20 blur-3xl"></div>
            <svg class="absolute right-8 top-28 w-96 h-96 text-gold-300/[0.06] hidden lg:block" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="95" stroke="currentColor" stroke-width="1"/>
                <circle cx="100" cy="100" r="68" stroke="currentColor" stroke-width="0.75" stroke-dasharray="4 4"/>
                <path d="M100 5L112 88L195 100L112 112L100 195L88 112L5 100L88 88L100 5Z" stroke="currentColor" stroke-width="1"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-gold-400/40 text-gold-300 text-xs font-medium tracking-wider uppercase mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span>
                    International Maritime &amp; Hospitality Recruitment
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1] text-white">
                    Wujudkan Karir Global di
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-200 via-gold-400 to-gold-200">
                        Kapal Pesiar
                    </span>
                    &amp; Perhotelan Berkelas Dunia
                </h1>

                <p class="mt-6 text-base sm:text-lg text-maroon-100/85 leading-relaxed max-w-2xl">
                    Omna Agency mendampingi calon pekerja profesional dari pendaftaran, seleksi, verifikasi dokumen privat, pelatihan, hingga keberangkatan dan pemantauan masa kontrak secara transparan dan terstruktur.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a href="{{ route('portal.register') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-gradient-to-r from-gold-300 via-gold-400 to-gold-500 text-maroon-950 font-semibold text-sm hover:from-gold-200 hover:to-gold-400 shadow-lg shadow-gold-500/20 transition">
                        Mulai Pendaftaran Kandidat
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#lowongan"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl border border-gold-300/30 bg-white/5 text-white font-medium text-sm hover:bg-white/10 transition">
                        Jelajahi Lowongan Terbuka
                    </a>
                </div>
            </div>

            {{-- Trust Metrics Strip --}}
            <div class="mt-16 grid grid-cols-2 lg:grid-cols-4 gap-4 pt-8 border-t border-gold-300/15">
                <div class="p-4 rounded-xl bg-white/[0.04] border border-gold-300/15">
                    <div class="text-2xl font-bold text-gold-300">2 Jalur</div>
                    <div class="mt-1 text-xs text-maroon-100/75">Cruise Ship &amp; Hospitality Internasional</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.04] border border-gold-300/15">
                    <div class="text-2xl font-bold text-white">{{ $branches->count() }} Cabang</div>
                    <div class="mt-1 text-xs text-maroon-100/75">Layanan Rekrutmen Multi-Cabang</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.04] border border-gold-300/15">
                    <div class="text-2xl font-bold text-white">{{ $openJobsCount > 0 ? $openJobsCount.'+' : 'Aktif' }}</div>
                    <div class="mt-1 text-xs text-maroon-100/75">Lowongan Terverifikasi Employer</div>
                </div>
                <div class="p-4 rounded-xl bg-white/[0.04] border border-gold-300/15">
                    <div class="text-2xl font-bold text-gold-300">100%</div>
                    <div class="mt-1 text-xs text-maroon-100/75">Dokumen Privat &amp; Proses Beraudit</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Two Signature Career Pathways --}}
    <section id="jalur" class="py-24 bg-gold-50/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-700">Jalur Penempatan Spesialis</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-maroon-950">
                    Standar Khusus untuk Setiap Industri
                </h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base">
                    Setiap jalur memiliki persyaratan dokumen, pelatihan, dan tahapan pra-keberangkatan yang dirancang spesifik mengikuti standar employer internasional.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Cruise Ship Card --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-maroon-950 via-maroon-900 to-maroon-950 text-white p-8 sm:p-10 shadow-xl border border-gold-400/20">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gold-400/15 rounded-full blur-2xl -mr-12 -mt-12"></div>
                    <div class="relative">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gold-400/15 text-gold-300 border border-gold-400/30">
                            Jalur 01 · Maritim
                        </span>
                        <h3 class="mt-4 text-2xl font-bold text-white">Cruise Ship (Kapal Pesiar)</h3>
                        <p class="mt-3 text-sm text-maroon-100/85 leading-relaxed">
                            Penempatan awak kapal pesiar internasional pada berbagai cruise line terkemuka dengan pengelolaan jadwal <em>joining</em>, pelabuhan embarkasi, dan rotasi kontrak.
                        </p>

                        <ul class="mt-6 space-y-2.5 text-sm text-maroon-50">
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-400 mt-0.5">✦</span>
                                <span>Departemen Galley/Culinary, Food &amp; Beverage, Bar, Housekeeping, dan Deck Support.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-400 mt-0.5">✦</span>
                                <span>Panduan verifikasi Paspor, Buku Pelaut, STCW/BST, Medical Maritim, dan Visa Kru.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-400 mt-0.5">✦</span>
                                <span>Pemantauan status <em>sign-on</em>, <em>onboard</em>, perpanjangan kontrak, hingga <em>sign-off</em>.</span>
                            </li>
                        </ul>

                        <div class="mt-8">
                            <a href="{{ route('portal.register') }}" class="inline-flex items-center text-sm font-semibold text-gold-300 hover:text-gold-200">
                                Daftar Jalur Cruise Ship →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Hospitality Card --}}
                <div class="relative overflow-hidden rounded-2xl bg-white border border-maroon-200/70 p-8 sm:p-10 shadow-sm">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gold-300/15 rounded-full blur-2xl -mr-12 -mt-12"></div>
                    <div class="relative">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-maroon-50 text-maroon-800 border border-maroon-200">
                            Jalur 02 · Darat &amp; Resort
                        </span>
                        <h3 class="mt-4 text-2xl font-bold text-maroon-950">Hospitality (Hotel, Resort &amp; Restoran)</h3>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                            Penempatan profesional di hotel bintang lima, luxury resort, vila, spa, dan restoran kelas internasional di Timur Tengah, Asia, Maldives, hingga Eropa.
                        </p>

                        <ul class="mt-6 space-y-2.5 text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-600 mt-0.5">✦</span>
                                <span>Departemen Front Office, Housekeeping, F&amp;B Service, Kitchen, Engineering, dan Spa.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-600 mt-0.5">✦</span>
                                <span>Verifikasi kualifikasi profesi, bahasa, medical check-up, dan visa kerja negara tujuan.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-gold-600 mt-0.5">✦</span>
                                <span>Orientasi kerja, konfirmasi kedatangan &amp; mulai kerja, serta pendampingan berkala.</span>
                            </li>
                        </ul>

                        <div class="mt-8">
                            <a href="{{ route('portal.register') }}" class="inline-flex items-center text-sm font-semibold text-maroon-800 hover:text-gold-700">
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
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-700">Kesempatan Terbuka</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-maroon-950">
                        Lowongan Terbaru
                    </h2>
                </div>
                <a href="{{ route('portal.register') }}" class="text-sm font-semibold text-maroon-800 hover:text-gold-700">
                    Daftar untuk Melamar →
                </a>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($openJobOrders as $jo)
                    <div class="group rounded-2xl border border-slate-200 p-6 hover:border-gold-400 hover:shadow-lg transition flex flex-col justify-between bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $jo->placementTrack?->code === 'cruise_ship' ? 'bg-maroon-50 text-maroon-800' : 'bg-gold-50 text-gold-800' }}">
                                    {{ $jo->placementTrack?->name }}
                                </span>
                                <span class="text-xs font-mono text-slate-400">{{ $jo->code }}</span>
                            </div>
                            <h3 class="mt-4 text-lg font-bold text-maroon-950 group-hover:text-maroon-700 transition">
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
                           class="mt-6 block text-center py-2.5 rounded-xl bg-maroon-900 text-white text-xs font-semibold hover:bg-gold-400 hover:text-maroon-950 transition">
                            Lamar Posisi Ini
                        </a>
                    </div>
                @empty
                    @foreach([
                        ['track' => 'Cruise Ship', 'badge' => 'bg-maroon-50 text-maroon-800', 'title' => 'Assistant Waiter & Bar Crew', 'meta' => 'Food & Beverage · International Cruises', 'dur' => '8–9 bulan'],
                        ['track' => 'Cruise Ship', 'badge' => 'bg-maroon-50 text-maroon-800', 'title' => 'Commis Chef & Galley Team', 'meta' => 'Culinary / Galley · European & Caribbean Routes', 'dur' => '8 bulan'],
                        ['track' => 'Hospitality', 'badge' => 'bg-gold-50 text-gold-800', 'title' => 'Front Office & Luxury Resort Attendant', 'meta' => '5-Star Hotel & Resort · UAE & Maldives', 'dur' => '24 bulan'],
                    ] as $sample)
                        <div class="rounded-2xl border border-slate-200 p-6 bg-gold-50/25 flex flex-col justify-between">
                            <div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sample['badge'] }}">{{ $sample['track'] }}</span>
                                <h3 class="mt-4 text-lg font-bold text-maroon-950">{{ $sample['title'] }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $sample['meta'] }}</p>
                                <div class="mt-4 pt-4 border-t border-slate-200/70 text-xs text-slate-600">
                                    Estimasi kontrak: <strong>{{ $sample['dur'] }}</strong>
                                </div>
                            </div>
                            <a href="{{ route('portal.register') }}"
                               class="mt-6 block text-center py-2.5 rounded-xl bg-maroon-900 text-white text-xs font-semibold hover:bg-gold-400 hover:text-maroon-950 transition">
                                Daftar Talent Pool
                            </a>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- Operational Process Steps --}}
    <section id="proses" class="py-24 bg-maroon-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-400">Alur Operasional Transparan</span>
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
                    <div class="p-6 rounded-2xl bg-white/[0.04] border border-gold-300/15">
                        <div class="text-3xl font-bold font-mono text-gold-400">{{ $step['no'] }}</div>
                        <h3 class="mt-4 text-lg font-semibold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-maroon-100/80 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Multi-Branch Network --}}
    <section id="cabang" class="py-24 bg-gold-50/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-700">Jaringan Kantor</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-maroon-950">
                    Kantor Cabang Omna Agency
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">
                    Pilih cabang terdekat saat mendaftar untuk pendampingan dokumen, interview, dan persiapan keberangkatan.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($branches as $branch)
                    <div class="bg-white rounded-2xl border border-maroon-200/60 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-maroon-950 text-gold-300">
                                    {{ $branch->code }}
                                </span>
                                @if($branch->is_headquarters)
                                    <span class="text-[11px] font-semibold text-gold-800 bg-gold-100 px-2 py-0.5 rounded-full">Pusat</span>
                                @endif
                            </div>
                            <h3 class="mt-4 text-base font-bold text-maroon-950">{{ $branch->name }}</h3>
                            <p class="mt-0.5 text-xs font-medium text-gold-700">{{ $branch->city ?? 'Indonesia' }}</p>

                            @if($branch->address)
                                <div class="mt-4 flex items-start gap-2 text-xs text-slate-600 leading-relaxed">
                                    <svg class="w-4 h-4 text-maroon-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $branch->address }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
                            @if($branch->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $branch->phone) }}" class="flex items-center gap-2 text-slate-700 hover:text-maroon-800 transition">
                                    <svg class="w-3.5 h-3.5 text-gold-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>{{ $branch->phone }}</span>
                                </a>
                            @endif
                            @if($branch->email)
                                <a href="mailto:{{ $branch->email }}" class="flex items-center gap-2 text-slate-700 hover:text-maroon-800 transition truncate">
                                    <svg class="w-3.5 h-3.5 text-gold-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate">{{ $branch->email }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-maroon-950 via-maroon-900 to-maroon-950 p-10 sm:p-14 text-center text-white relative overflow-hidden shadow-2xl border border-gold-400/20">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(217,174,67,0.22),transparent_55%)]"></div>
                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">Siap Memulai Perjalanan Karir Internasional Anda?</h2>
                    <p class="mt-4 text-sm sm:text-base text-maroon-100/85 max-w-xl mx-auto">
                        Buat akun Portal Kandidat Anda sekarang untuk mendapatkan nomor registrasi resmi dan mulai melengkapi berkas secara aman.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('portal.register') }}"
                           class="px-8 py-3.5 rounded-xl bg-gradient-to-r from-gold-300 via-gold-400 to-gold-500 text-maroon-950 font-semibold text-sm hover:from-gold-200 hover:to-gold-400 transition">
                            Daftar Kandidat Sekarang
                        </a>
                        <a href="{{ route('portal.login') }}"
                           class="px-8 py-3.5 rounded-xl border border-gold-300/30 text-white font-medium text-sm hover:bg-white/10 transition">
                            Masuk Portal Kandidat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-maroon-950 text-maroon-200/75 border-t border-gold-400/15 py-12 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="font-semibold text-gold-300 tracking-wide">OMNA AGENCY</span>
                <span class="mx-2">·</span>
                <span>International Cruise Ship &amp; Hospitality Recruitment</span>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('portal.register') }}" class="hover:text-gold-300 transition">Pendaftaran</a>
                <a href="{{ route('portal.login') }}" class="hover:text-gold-300 transition">Portal Kandidat</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Back-Office Staf</a>
            </div>
        </div>
    </footer>
</body>
</html>
