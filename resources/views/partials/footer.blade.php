@php
    $footerLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Berita & Pengumuman', 'route' => 'posts.index'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index'],
        ['label' => 'Publikasi & Riset', 'route' => 'publications.index'],
        ['label' => 'Direktori Peneliti', 'route' => 'researchers.index'],
    ];
@endphp

<footer class="border-t border-dark-outline-variant bg-navy-deep text-light-inverse-on-surface">
    <div class="mx-auto max-w-7xl px-4 py-12 md:px-6">
        <div class="grid grid-cols-1 gap-8 border-b border-dark-outline-variant pb-8 md:grid-cols-12">
            <div class="flex flex-col gap-3 md:col-span-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-secondary text-light-on-secondary">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 19V5H8.5L12 12L15.5 5H20V19H17V10.5L13.2 18H10.8L7 10.5V19H4Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <span class="font-headline text-headline-sm text-light-on-primary">Institut Teknologi Nusantara</span>
                </div>
                <p class="flex max-w-sm items-start gap-2 font-body text-body-md text-dark-on-surface-variant">
                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                    <span>Jl. Ganesha Inovasi No. 12, Kawasan Sains &amp; Teknologi, Bandung 40132, Indonesia.</span>
                </p>
                <p class="max-w-sm font-body text-body-md text-dark-on-surface-variant">
                    Portal resmi informasi akademik, riset, dan inovasi Institut Teknologi Nusantara.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:col-span-4">
                <h3 class="font-headline text-title-md text-light-on-primary">Tautan Cepat</h3>
                <ul class="grid grid-cols-1 gap-2 font-body text-body-md text-dark-on-surface-variant sm:grid-cols-2">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="transition-colors duration-150 hover:text-light-on-primary">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-col gap-3 md:col-span-3">
                <h3 class="font-headline text-title-md text-light-on-primary">Kontak Resmi</h3>
                <div class="flex flex-col gap-2 font-body text-body-md text-dark-on-surface-variant">
                    <span class="flex items-center gap-2">
                        <x-icon name="phone" class="h-4 w-4 shrink-0 text-tech-blue" />
                        <span>Telepon: (022) 250-8100</span>
                    </span>
                    <span class="flex items-center gap-2">
                        <x-icon name="envelope" class="h-4 w-4 shrink-0 text-tech-blue" />
                        <span>Surel: humas@itn.ac.id</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-4 pt-6 sm:flex-row">
            <p class="text-center font-body text-body-md text-dark-on-surface-variant sm:text-left">
                &copy; {{ date('Y') }} Institut Teknologi Nusantara (ITN). Seluruh hak cipta dilindungi.
            </p>
            <span class="font-mono text-mono-sm text-dark-outline">Portal Resmi v2.4</span>
        </div>
    </div>
</footer>
