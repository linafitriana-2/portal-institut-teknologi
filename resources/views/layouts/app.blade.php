<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Institut Teknologi Nusantara (ITN)')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Institut Teknologi Nusantara (ITN) — informasi akademik, berita, pengumuman, program studi, fasilitas, serta publikasi dan riset dosen.')">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-light-background font-body text-light-on-background antialiased">
    <div class="flex min-h-screen flex-col" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false">
        <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-light-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-light-on-primary">
            Lewati ke konten utama
        </a>

        @include('partials.navbar')

        <main id="konten-utama" class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @stack('scripts')
</body>
</html>
