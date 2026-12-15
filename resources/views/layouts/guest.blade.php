<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Omna Agency') — Sistem Informasi Rekrutmen & Keberangkatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800">
    <div class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-maroon-900 text-gold-300 font-bold text-lg shadow-sm ring-1 ring-gold-400/40">
                OA
            </div>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-maroon-950">Omna Agency</h1>
            <p class="mt-1 text-sm text-slate-500">Rekrutmen & Penempatan Cruise Ship dan Hospitality</p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full @yield('card_width', 'sm:max-w-md')">
            <div class="bg-white py-8 px-6 shadow-sm ring-1 ring-slate-200 sm:rounded-xl sm:px-10">
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-800">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
