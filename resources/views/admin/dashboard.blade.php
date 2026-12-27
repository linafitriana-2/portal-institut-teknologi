@extends('layouts.admin')

@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;

    $cards = [
        [
            'label' => 'Berita',
            'value' => $stats['berita'],
            'icon' => 'newspaper',
            'route' => route('admin.posts.index', ['type' => 'berita']),
            'allowed' => true,
        ],
        [
            'label' => 'Pengumuman',
            'value' => $stats['pengumuman'],
            'icon' => 'megaphone',
            'route' => route('admin.posts.index', ['type' => 'pengumuman']),
            'allowed' => true,
        ],
        [
            'label' => 'Peneliti',
            'value' => $stats['researchers'],
            'icon' => 'users',
            'route' => route('admin.researchers.index'),
            'allowed' => true,
        ],
        [
            'label' => 'Publikasi',
            'value' => $stats['publications'],
            'icon' => 'book-open',
            'route' => route('admin.publications.index'),
            'allowed' => true,
        ],
        [
            'label' => 'Program Studi',
            'value' => $stats['study_programs'],
            'icon' => 'academic-cap',
            'route' => route('admin.study-programs.index'),
            'allowed' => $isAdmin,
        ],
        [
            'label' => 'Fasilitas',
            'value' => $stats['facilities'],
            'icon' => 'building-library',
            'route' => route('admin.facilities.index'),
            'allowed' => $isAdmin,
        ],
        [
            'label' => 'Pengguna',
            'value' => $stats['users'],
            'icon' => 'identification',
            'route' => route('admin.users.index'),
            'allowed' => $isAdmin,
        ],
    ];
@endphp

@section('title', 'Dashboard — Panel Admin ITN')
@section('heading', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-6">
        <section class="rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Selamat datang, {{ auth()->user()->name }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        @if ($isAdmin)
                            Anda masuk sebagai <strong class="font-semibold text-light-on-surface">Admin</strong> dan dapat mengelola seluruh konten serta pengguna portal.
                        @else
                            Anda masuk sebagai <strong class="font-semibold text-light-on-surface">Editor</strong> dan dapat mengelola berita, pengumuman, peneliti, dan publikasi.
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.posts.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tulis Berita</span>
                    </a>
                    <a href="{{ route('admin.publications.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Publikasi</span>
                    </a>
                </div>
            </div>
        </section>

        <section aria-label="Ringkasan konten" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $card)
                @if ($card['allowed'])
                    <a href="{{ $card['route'] }}"
                       class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 transition-colors duration-150 hover:border-tech-blue">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-light-primary-container text-light-on-primary-container">
                            <x-icon :name="$card['icon']" class="h-5 w-5" />
                        </span>
                        <div class="flex min-w-0 flex-col">
                            <span class="font-mono text-headline-md tabular-nums text-light-on-surface">{{ $card['value'] }}</span>
                            <span class="truncate font-label text-label-sm text-light-on-surface-variant">{{ $card['label'] }}</span>
                        </div>
                    </a>
                @endif
            @endforeach
        </section>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <section class="flex min-w-0 flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6">
                <header class="flex items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
                    <h2 class="font-headline text-title-md text-light-on-surface">Konten Terbaru diperbarui</h2>
                    <a href="{{ route('admin.posts.index') }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-sm text-light-primary hover:text-tech-blue">
                        <span>Kelola</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </header>

                @if ($latestPosts->isEmpty())
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada konten berita atau pengumuman.</p>
                @else
                    <ul class="flex flex-col divide-y divide-light-outline-variant/70">
                        @foreach ($latestPosts as $post)
                            <li class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                                <div class="min-w-0">
                                    <p class="truncate font-label text-label-lg text-light-on-surface">{{ $post->title }}</p>
                                    <p class="font-mono text-mono-sm text-light-outline">
                                        {{ $post->type === 'berita' ? 'Berita' : 'Pengumuman' }}
                                        @if ($post->category)
                                            &bull; {{ $post->category }}
                                        @endif
                                        &bull; {{ $post->published_date_short }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="inline-flex shrink-0 items-center gap-1.5 self-start rounded border border-light-outline-variant px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container-low sm:self-auto">
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    <span>Ubah</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="flex min-w-0 flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6">
                <header class="flex items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
                    <h2 class="font-headline text-title-md text-light-on-surface">Publikasi Terbaru diperbarui</h2>
                    <a href="{{ route('admin.publications.index') }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-sm text-light-primary hover:text-tech-blue">
                        <span>Kelola</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </header>

                @if ($latestPublications->isEmpty())
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data publikasi.</p>
                @else
                    <ul class="flex flex-col divide-y divide-light-outline-variant/70">
                        @foreach ($latestPublications as $publication)
                            <li class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                                <div class="min-w-0">
                                    <p class="truncate font-label text-label-lg text-light-on-surface">{{ $publication->title }}</p>
                                    <p class="font-mono text-mono-sm text-light-outline">
                                        {{ $publication->type }} &bull; {{ $publication->year }}
                                        @if ($publication->researcher)
                                            &bull; {{ $publication->researcher->name }}
                                        @endif
                                    </p>
                                </div>
                                <a href="{{ route('admin.publications.edit', $publication) }}"
                                   class="inline-flex shrink-0 items-center gap-1.5 self-start rounded border border-light-outline-variant px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container-low sm:self-auto">
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    <span>Ubah</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
