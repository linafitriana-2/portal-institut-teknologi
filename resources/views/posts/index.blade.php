@extends('layouts.app')

@php
    $isBerita = $type === 'berita';
    $indexRoute = $isBerita ? 'posts.index' : 'announcements.index';
    $pageTitle = $isBerita ? 'Berita Kampus' : 'Pengumuman Resmi';
    $eyebrow = $isBerita ? 'Warta Kampus' : 'Informasi Resmi';
    $description = $isBerita
        ? 'Ikuti perkembangan terbaru kegiatan akademik, riset, prestasi mahasiswa, dan kerja sama Institut Teknologi Nusantara.'
        : 'Dapatkan informasi resmi terkait akademik, admisi, perpustakaan, dan kegiatan kemahasiswaan di Institut Teknologi Nusantara.';
    $activeClass = 'border-light-primary text-light-primary';
    $inactiveClass = 'border-transparent text-light-on-surface-variant hover:border-light-outline-variant hover:text-light-primary';
@endphp

@section('title', $pageTitle . ' — Institut Teknologi Nusantara (ITN)')
@section('meta_description', $description)

@section('content')
    <x-page-hero :eyebrow="$eyebrow" :title="$pageTitle" :description="$description" icon="newspaper" />

    <section class="bg-light-surface-container-low py-8 md:py-12">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-6 flex flex-col gap-4 border-b border-light-outline-variant sm:flex-row sm:items-end sm:justify-between">
                <nav aria-label="Filter kategori" class="flex items-center gap-4">
                    <a href="{{ route('posts.index') }}"
                       @if ($isBerita) aria-current="page" @endif
                       class="inline-flex items-center gap-2 border-b-2 px-1 pb-3 font-label text-label-lg transition-colors duration-150 {{ $isBerita ? $activeClass : $inactiveClass }}">
                        <x-icon name="newspaper" class="h-4 w-4" />
                        <span>Berita</span>
                        <span class="rounded-full bg-light-surface-container px-2 py-0.5 font-mono text-mono-sm tabular-nums text-light-on-surface-variant">{{ $counts['berita'] }}</span>
                    </a>
                    <a href="{{ route('announcements.index') }}"
                       @if (! $isBerita) aria-current="page" @endif
                       class="inline-flex items-center gap-2 border-b-2 px-1 pb-3 font-label text-label-lg transition-colors duration-150 {{ ! $isBerita ? $activeClass : $inactiveClass }}">
                        <x-icon name="megaphone" class="h-4 w-4" />
                        <span>Pengumuman</span>
                        <span class="rounded-full bg-light-surface-container px-2 py-0.5 font-mono text-mono-sm tabular-nums text-light-on-surface-variant">{{ $counts['pengumuman'] }}</span>
                    </a>
                </nav>

                <p class="pb-3 font-body text-body-md tabular-nums text-light-on-surface-variant">
                    Menampilkan {{ $posts->count() }} dari {{ $totalFiltered }} {{ $isBerita ? 'berita' : 'pengumuman' }} ditemukan
                </p>
            </div>

            <div class="mb-6 flex flex-wrap items-center gap-2" aria-label="Filter kategori">
                <span class="mr-1 inline-flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                    <x-icon name="flag" class="h-3.5 w-3.5" />
                    <span>Kategori:</span>
                </span>

                <a href="{{ route($indexRoute) }}"
                   @if ($category === '') aria-current="true" @endif
                   class="inline-flex items-center rounded-full px-3.5 py-1.5 font-label text-label-sm transition-colors duration-150 {{ $category === '' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-tech-blue hover:text-light-primary' }}">
                    Semua
                </a>

                @foreach ($categories as $item)
                    <a href="{{ route($indexRoute, ['kategori' => $item]) }}"
                       @if ($category === $item) aria-current="true" @endif
                       class="inline-flex items-center rounded-full px-3.5 py-1.5 font-label text-label-sm transition-colors duration-150 {{ $category === $item ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-tech-blue hover:text-light-primary' }}">
                        {{ $item }}
                    </a>
                @endforeach
            </div>

            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
                    @foreach ($posts as $post)
                        @include('partials.post-card', ['post' => $post])
                    @endforeach
                </div>

                @include('partials.pagination', [
                    'paginator' => $posts,
                    'ariaLabel' => 'Paginasi ' . strtolower($pageTitle),
                ])
            @else
                <div class="mx-auto flex max-w-md flex-col items-center gap-3 rounded-md border border-light-outline-variant bg-light-surface p-10 text-center">
                    <x-icon name="search-off" class="h-10 w-10 text-light-outline" />
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Belum Ada Konten</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Belum ada {{ $isBerita ? 'berita' : 'pengumuman' }} yang dipublikasikan saat ini.
                    </p>
                    <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
