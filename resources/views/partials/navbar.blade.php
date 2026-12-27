@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Berita & Pengumuman', 'route' => 'posts.index', 'active' => request()->routeIs('posts.*', 'announcements.*')],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Publikasi & Riset', 'route' => 'publications.index', 'active' => request()->routeIs('publications.*', 'researchers.*')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface/95 backdrop-blur supports-[backdrop-filter]:bg-light-surface/90">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 md:h-20 md:gap-4 md:px-6">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-3" aria-label="Beranda Institut Teknologi Nusantara">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-primary text-light-on-primary">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 19V5H8.5L12 12L15.5 5H20V19H17V10.5L13.2 18H10.8L7 10.5V19H4Z" fill="currentColor"></path>
                </svg>
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="font-headline text-title-md font-semibold leading-tight text-light-on-surface">ITN</span>
                <span class="hidden whitespace-nowrap font-body text-label-sm text-light-on-surface-variant sm:inline">Institut Teknologi Nusantara</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-5 xl:flex">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="whitespace-nowrap border-b-2 py-1 font-label text-label-lg transition-colors duration-150 ease-out {{ $link['active'] ? 'border-light-primary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:border-light-outline-variant hover:text-light-primary' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="hidden items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue sm:inline-flex">
                    <x-icon name="dashboard" class="h-4 w-4" />
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue sm:inline-flex">
                    <x-icon name="lock" class="h-4 w-4" />
                    <span>Login Admin</span>
                </a>
            @endauth

            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface text-light-on-surface transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue xl:hidden">
                <x-icon name="menu" x-show="!mobileOpen" class="h-5 w-5" />
                <x-icon name="x-mark" x-show="mobileOpen" x-cloak class="h-5 w-5" />
            </button>
        </div>
    </div>

    <div id="mobile-nav"
         x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-y-2 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="-translate-y-2 opacity-0"
         class="border-t border-light-outline-variant bg-light-surface xl:hidden">
        <nav aria-label="Navigasi seluler" class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 md:px-6">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @click="mobileOpen = false"
                   @if ($link['active']) aria-current="page" @endif
                   class="rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-150 {{ $link['active'] ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="mt-3 inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                    <x-icon name="dashboard" class="h-4 w-4" />
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="mt-3 inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                    <x-icon name="lock" class="h-4 w-4" />
                    <span>Login Admin</span>
                </a>
            @endauth
        </nav>
    </div>
</header>
