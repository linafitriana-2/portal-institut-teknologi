@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    $menu = array_values(array_filter([
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'pattern' => 'admin.dashboard',
            'icon' => 'dashboard',
            'allowed' => true,
        ],
        [
            'label' => 'Berita & Pengumuman',
            'route' => 'admin.posts.index',
            'pattern' => 'admin.posts.*',
            'icon' => 'newspaper',
            'allowed' => true,
        ],
        [
            'label' => 'Peneliti',
            'route' => 'admin.researchers.index',
            'pattern' => 'admin.researchers.*',
            'icon' => 'users',
            'allowed' => true,
        ],
        [
            'label' => 'Publikasi',
            'route' => 'admin.publications.index',
            'pattern' => 'admin.publications.*',
            'icon' => 'book-open',
            'allowed' => true,
        ],
        [
            'label' => 'Program Studi',
            'route' => 'admin.study-programs.index',
            'pattern' => 'admin.study-programs.*',
            'icon' => 'academic-cap',
            'allowed' => $isAdmin,
        ],
        [
            'label' => 'Fasilitas',
            'route' => 'admin.facilities.index',
            'pattern' => 'admin.facilities.*',
            'icon' => 'building-library',
            'allowed' => $isAdmin,
        ],
        [
            'label' => 'Pengguna',
            'route' => 'admin.users.index',
            'pattern' => 'admin.users.*',
            'icon' => 'identification',
            'allowed' => $isAdmin,
        ],
    ]));
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin') — Institut Teknologi Nusantara (ITN)</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-container-low font-body text-light-on-background antialiased">
    <div class="min-h-screen lg:flex" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <a href="#admin-konten"
           class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-light-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-light-on-primary">
            Lewati ke konten utama
        </a>

        {{-- Overlay sidebar seluler --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-navy-deep/60 lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-40 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-dark-outline-variant bg-navy-deep text-light-inverse-on-surface transition-transform duration-200 ease-out lg:static lg:z-auto lg:w-64 lg:max-w-none lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-dark-outline-variant px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-secondary text-light-on-secondary">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 19V5H8.5L12 12L15.5 5H20V19H17V10.5L13.2 18H10.8L7 10.5V19H4Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <span class="flex min-w-0 flex-col leading-tight">
                        <span class="font-headline text-title-md font-semibold text-light-on-primary">Panel Admin</span>
                        <span class="truncate font-body text-label-sm text-dark-on-surface-variant">Portal ITN</span>
                    </span>
                </a>
                <button type="button"
                        @click="sidebarOpen = false"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded border border-dark-outline-variant text-dark-on-surface-variant hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue lg:hidden"
                        aria-label="Tutup menu">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <nav aria-label="Navigasi panel admin" class="flex-1 overflow-y-auto px-3 py-4">
                <ul class="flex flex-col gap-1">
                    @foreach ($menu as $item)
                        @if ($item['allowed'])
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @if ($active) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-150 {{ $active ? 'bg-light-primary text-light-on-primary' : 'text-dark-on-surface-variant hover:bg-dark-surface-container-low hover:text-light-on-primary' }}">
                                    <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>

            <div class="shrink-0 border-t border-dark-outline-variant p-4">
                <div class="mb-3 flex items-start gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-dark-surface-container-high font-headline text-label-lg text-dark-on-surface">
                        {{ strtoupper(mb_substr($user?->name ?? 'ITN', 0, 1)) }}
                    </span>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-label text-label-lg text-light-on-primary">{{ $user?->name }}</span>
                        <span class="font-mono text-mono-sm uppercase text-dark-on-surface-variant">{{ $user?->role }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded border border-dark-outline-variant px-3 py-2 font-label text-label-lg text-dark-on-surface-variant transition-colors duration-150 hover:border-tech-blue hover:bg-dark-surface-container-low hover:text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area konten --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex min-h-16 items-center justify-between gap-3 border-b border-light-outline-variant bg-light-surface/95 px-4 backdrop-blur md:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue lg:hidden"
                            aria-controls="admin-sidebar"
                            aria-label="Buka menu navigasi admin">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Panel Administrasi</p>
                        <h1 class="truncate font-headline text-headline-sm text-light-on-surface">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('home') }}"
                       class="hidden items-center justify-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low sm:inline-flex">
                        <x-icon name="external-link" class="h-4 w-4" />
                        <span>Lihat Portal</span>
                    </a>
                    <span class="inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-on-primary-container">
                        {{ $isAdmin ? 'Admin' : 'Editor' }}
                    </span>
                </div>
            </header>

            <main id="admin-konten" class="flex-1 px-4 py-6 md:px-6 md:py-8">
                @if (session('status'))
                    <div role="status" class="mb-5 flex items-start gap-2 rounded border border-success/30 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 flex items-start gap-2 rounded border border-light-error/30 bg-light-error-container px-4 py-3 font-body text-body-md text-light-on-error-container">
                        <x-icon name="x-mark" class="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
