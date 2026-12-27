@extends('layouts.app')

@section('title', $researcher->name . ' — Peneliti Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Profil ' . $researcher->name . ' — ' . ($researcher->position ?? 'Dosen Peneliti') . ' ' . $researcher->study_program_name . ', bidang keahlian ' . $researcher->expertise . '.')

@section('content')
    <div class="bg-light-surface-container-low py-8 md:py-12">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:px-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2">
                    <li class="inline-flex items-center gap-2">
                        <a href="{{ route('home') }}" class="font-body text-body-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">Beranda</a>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-light-outline" />
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <a href="{{ route('researchers.index') }}" class="font-body text-body-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">Peneliti</a>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-light-outline" />
                    </li>
                    <li aria-current="page">
                        <span class="font-label text-label-lg text-light-on-surface">{{ $researcher->name }}</span>
                    </li>
                </ol>
            </nav>

            <section class="rounded-md border border-light-outline-variant bg-light-surface p-6 md:p-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-12 md:gap-8">
                    <div class="flex flex-col items-start gap-4 md:col-span-4">
                        @if ($researcher->photo_url)
                            <img src="{{ $researcher->photo_url }}"
                                 alt="Foto {{ $researcher->name }}"
                                 class="aspect-square w-32 rounded-md border border-light-outline-variant object-cover md:w-full md:max-w-xs">
                        @else
                            <span class="flex aspect-square w-32 items-center justify-center rounded-md border border-light-outline-variant bg-light-primary-container font-headline text-display-lg-mobile text-light-on-primary-container md:w-full md:max-w-xs">
                                {{ $researcher->initials }}
                            </span>
                        @endif

                        <div class="flex w-full flex-col gap-2 rounded border border-light-outline-variant bg-light-surface-container-low p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label text-label-sm text-light-outline">Publikasi Tercatat</span>
                                <span class="font-mono text-title-md tabular-nums text-light-on-surface">{{ $researcher->publications_count }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label text-label-sm text-light-outline">NIDN</span>
                                <span class="font-mono text-mono-sm tabular-nums text-light-on-surface">{{ $researcher->nidn }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex min-w-0 flex-col gap-5 md:col-span-8">
                        <div class="flex flex-col gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $researcher->position ?? 'Dosen Peneliti' }}</span>
                                <span class="inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-on-primary-container">{{ $researcher->study_program_name }}</span>
                            </div>
                            <h1 class="text-balance font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                                {{ $researcher->name }}
                            </h1>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $researcher->faculty }} &bull; Institut Teknologi Nusantara</p>
                        </div>

                        <p class="max-w-prose text-pretty font-body text-body-lg text-light-on-surface-variant">
                            {{ $researcher->bio ?? 'Profil peneliti sedang dilengkapi.' }}
                        </p>

                        <dl class="grid grid-cols-1 gap-4 border-t border-light-outline-variant pt-5 sm:grid-cols-2">
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Bidang Keahlian</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $researcher->expertise }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Surel</dt>
                                <dd class="break-all">
                                    <a href="mailto:{{ $researcher->email }}" class="font-body text-body-md text-light-primary transition-colors duration-150 hover:text-tech-blue">{{ $researcher->email }}</a>
                                </dd>
                            </div>
                        </dl>

                        <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-5">
                            <a href="{{ route('publications.index', ['q' => $researcher->name]) }}"
                               class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                                <x-icon name="book-open" class="h-4 w-4" />
                                <span>Cari Publikasi Peneliti</span>
                            </a>
                            <a href="{{ route('researchers.index') }}"
                               class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                                <x-icon name="arrow-left" class="h-4 w-4" />
                                <span>Kembali ke Direktori</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant pb-3">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Publikasi &amp; Riset Peneliti</h2>
                    <span class="font-mono text-mono-sm tabular-nums text-light-outline">{{ $researcher->publications_count }} Publikasi</span>
                </div>

                @if ($publications->isNotEmpty())
                    <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                        @foreach ($publications as $publication)
                            @include('partials.publication-card', ['publication' => $publication])
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center gap-3 rounded-md border border-light-outline-variant bg-light-surface p-10 text-center">
                        <x-icon name="book-open" class="h-10 w-10 text-light-outline" />
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Belum Ada Publikasi Tercatat</h3>
                        <p class="max-w-md font-body text-body-md text-light-on-surface-variant">
                            Publikasi ilmiah peneliti ini akan segera ditambahkan ke repositori portal ITN.
                        </p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
