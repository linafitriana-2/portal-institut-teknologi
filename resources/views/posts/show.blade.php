@extends('layouts.app')

@php
    $isBerita = $post['type'] === 'berita';
    $sectionLabel = $isBerita ? 'Berita' : 'Pengumuman';
    $indexRoute = $isBerita ? 'posts.index' : 'announcements.index';
    $indexUrl = route($indexRoute);
    $badgeClass = $isBerita
        ? 'bg-light-secondary-container text-light-on-secondary-container'
        : 'bg-light-primary-container text-light-on-primary-container';
@endphp

@section('title', $post['title'] . ' — Institut Teknologi Nusantara (ITN)')
@section('meta_description', $post['excerpt'])

@section('content')
    <div class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-4 pt-8 md:px-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2">
                    <li class="inline-flex items-center gap-2">
                        <a href="{{ route('home') }}" class="font-body text-body-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">Beranda</a>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-light-outline" />
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <a href="{{ $indexUrl }}" class="font-body text-body-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">{{ $sectionLabel }}</a>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-light-outline" />
                    </li>
                    <li aria-current="page" class="min-w-0">
                        <span class="line-clamp-1 font-label text-label-lg text-light-on-surface">{{ $post['title'] }}</span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 md:px-6 md:py-12">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                <article class="flex min-w-0 flex-col gap-6 rounded-md border border-light-outline-variant bg-light-surface p-5 sm:p-6 md:p-8 lg:col-span-8">
                    <header class="flex flex-col gap-4 border-b border-light-outline-variant pb-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClass }}">{{ $sectionLabel }}</span>
                            <span class="inline-flex items-center rounded-full bg-light-surface-container px-3 py-1 font-label text-label-sm text-light-on-surface-variant">{{ $post['category'] ?? 'Kampus' }}</span>
                        </div>

                        <h1 class="text-balance font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                            {{ $post['title'] }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-body text-body-md text-light-on-surface-variant">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="user" class="h-4 w-4 text-tech-blue" />
                                <span>{{ $post['author'] }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm tabular-nums">
                                <x-icon name="calendar" class="h-4 w-4 text-tech-blue" />
                                <span>{{ $post['published_date'] }}</span>
                            </span>
                        </div>
                    </header>

                    @if (! empty($post['thumbnail']))
                        <figure class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container">
                            <img src="{{ asset($post['thumbnail']) }}"
                                 alt="{{ $post['title'] }}"
                                 class="aspect-video w-full object-cover">
                        </figure>
                    @endif

                    <div class="flex flex-col gap-5 font-body text-body-lg text-light-on-surface-variant">
                        @foreach ($post['content'] as $paragraph)
                            <p class="text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant pt-6">
                        <a href="{{ $indexUrl }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span>Kembali ke Daftar {{ $sectionLabel }}</span>
                        </a>
                        <span class="font-mono text-mono-sm tabular-nums text-light-outline">{{ $post['published_date_short'] }}</span>
                    </footer>
                </article>

                <aside class="flex min-w-0 flex-col gap-6 lg:col-span-4">
                    @if ($related->isNotEmpty())
                        <section class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6">
                            <header class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                                <h2 class="font-headline text-title-md text-light-on-surface">{{ $sectionLabel }} Lainnya</h2>
                                <span class="font-label text-label-sm text-light-secondary">{{ $related->count() }} Artikel</span>
                            </header>

                            <div class="flex flex-col gap-3">
                                @foreach ($related as $item)
                                    @php $relatedUrl = route($item['type'] === 'berita' ? 'posts.show' : 'announcements.show', $item['slug']); @endphp
                                    <a href="{{ $relatedUrl }}" class="group flex flex-col gap-1 rounded border border-light-outline-variant/70 bg-light-surface-container-low p-3.5 transition-colors duration-150 hover:border-tech-blue hover:bg-light-surface">
                                        <span class="font-mono text-mono-sm tabular-nums text-light-primary">{{ $item['published_date_short'] }}</span>
                                        <span class="font-headline text-title-md font-semibold text-light-on-surface transition-colors duration-150 group-hover:text-light-primary">{{ $item['title'] }}</span>
                                    </a>
                                @endforeach
                            </div>

                            <a href="{{ $indexUrl }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-primary hover:text-light-on-primary">
                                <span>Lihat Semua {{ $sectionLabel }}</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </section>
                    @endif

                    <section class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6">
                        <h2 class="border-b border-light-outline-variant pb-3 font-headline text-title-md text-light-on-surface">Jelajahi Portal</h2>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('study-programs.index') }}" class="inline-flex items-center justify-between gap-2 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-150 hover:bg-light-surface-container-low hover:text-light-primary">
                                <span class="inline-flex items-center gap-2">
                                    <x-icon name="academic-cap" class="h-4 w-4 text-tech-blue" />
                                    <span>Program Studi</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('facilities.index') }}" class="inline-flex items-center justify-between gap-2 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-150 hover:bg-light-surface-container-low hover:text-light-primary">
                                <span class="inline-flex items-center gap-2">
                                    <x-icon name="building" class="h-4 w-4 text-tech-blue" />
                                    <span>Fasilitas Kampus</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('publications.index') }}" class="inline-flex items-center justify-between gap-2 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-150 hover:bg-light-surface-container-low hover:text-light-primary">
                                <span class="inline-flex items-center gap-2">
                                    <x-icon name="book-open" class="h-4 w-4 text-tech-blue" />
                                    <span>Publikasi &amp; Riset</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('researchers.index') }}" class="inline-flex items-center justify-between gap-2 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-150 hover:bg-light-surface-container-low hover:text-light-primary">
                                <span class="inline-flex items-center gap-2">
                                    <x-icon name="users" class="h-4 w-4 text-tech-blue" />
                                    <span>Direktori Peneliti</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
@endsection
