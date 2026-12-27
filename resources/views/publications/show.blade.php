@extends('layouts.app')

@php
    $researcher = $publication->researcher;
    $badgeClass = match ($publication->type) {
        'Jurnal' => 'bg-light-secondary-container text-light-on-secondary-container',
        'Prosiding' => 'bg-light-primary-container text-light-on-primary-container',
        'Buku' => 'bg-success-container text-on-success-container',
        default => 'bg-warning-container text-on-warning-container',
    };
    $detailTypeLabel = match ($publication->type) {
        'Jurnal' => 'Jurnal Ilmiah',
        'Prosiding' => 'Prosiding Konferensi',
        'Buku' => 'Buku Ajar',
        default => 'Riset Terapan',
    };
@endphp

@section('title', $publication->title . ' — Publikasi & Riset ITN')
@section('meta_description', \Illuminate\Support\Str::limit($publication->abstract, 155))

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
                        <a href="{{ route('publications.index') }}" class="font-body text-body-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">Publikasi &amp; Riset</a>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 text-light-outline" />
                    </li>
                    <li aria-current="page">
                        <span class="font-label text-label-lg text-light-on-surface">Detail Publikasi</span>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                <article class="flex min-w-0 flex-col gap-6 rounded-md border border-light-outline-variant bg-light-surface p-5 sm:p-6 md:p-8 lg:col-span-8">
                    <header class="flex flex-col gap-4 border-b border-light-outline-variant pb-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClass }}">{{ $publication->type }}</span>
                            <span class="inline-flex items-center rounded-full bg-light-primary-container px-2.5 py-0.5 font-mono text-mono-sm tabular-nums text-light-on-primary-container">{{ $publication->year }}</span>
                        </div>

                        <h1 class="text-balance font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                            {{ $publication->title }}
                        </h1>

                        <p class="flex items-start gap-2 font-body text-body-md text-light-on-surface-variant">
                            <x-icon name="book-open" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                            <span>Dipublikasikan pada <span class="font-semibold text-light-on-surface">{{ $publication->venue }}</span></span>
                        </p>

                        <dl class="grid grid-cols-1 gap-4 rounded border border-light-outline-variant bg-light-surface-container-low p-4 sm:grid-cols-3">
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Tahun Terbit</dt>
                                <dd class="font-mono text-body-md tabular-nums text-light-on-surface">{{ $publication->year }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Jenis Publikasi</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $detailTypeLabel }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Penerbit</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $publication->publisher ?? $publication->venue }}</dd>
                            </div>
                        </dl>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                            @if ($publication->identifier)
                                <span class="break-all font-mono text-mono-sm tabular-nums text-light-on-surface-variant">
                                    {{ $publication->identifier }}
                                </span>
                            @else
                                <span></span>
                            @endif

                            @if (! empty($publication->doi_url))
                                <a href="{{ $publication->doi_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue focus-visible:ring-offset-2">
                                    <x-icon name="external-link" class="h-4 w-4" />
                                    <span>Buka Tautan DOI</span>
                                </a>
                            @endif
                        </div>
                    </header>

                    <section class="flex flex-col gap-3">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Abstrak</h2>
                        <div class="flex max-w-prose flex-col gap-4">
                            @foreach ($publication->abstract_paragraphs as $paragraph)
                                <p class="text-pretty font-body text-body-lg text-light-on-surface-variant">{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        @if (! empty($publication->keyword_list))
                            <div class="flex flex-wrap items-center gap-2 pt-4">
                                <span class="mr-1 font-label text-label-sm text-light-outline">Kata Kunci:</span>
                                @foreach ($publication->keyword_list as $keyword)
                                    <span class="rounded bg-light-surface-container px-2.5 py-1 font-label text-label-sm text-light-on-surface-variant">{{ $keyword }}</span>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </article>

                <aside class="flex min-w-0 flex-col gap-6 lg:col-span-4">
                    @if ($researcher)
                        <section class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface p-6">
                            <header class="flex items-center justify-between gap-2 border-b border-light-outline-variant pb-3">
                                <h2 class="font-headline text-title-md text-light-on-surface">Profil Dosen Peneliti</h2>
                                <span class="font-label text-label-sm text-light-secondary">Penulis Utama</span>
                            </header>

                            <div class="flex items-center gap-4">
                                @if ($researcher->photo_url)
                                    <img src="{{ $researcher->photo_url }}"
                                         alt="Foto {{ $researcher->name }}"
                                         loading="lazy"
                                         class="h-16 w-16 shrink-0 rounded-full border border-light-outline-variant object-cover">
                                @else
                                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-light-outline-variant bg-light-primary-container font-headline text-headline-sm text-light-on-primary-container">
                                        {{ $researcher->initials }}
                                    </span>
                                @endif
                                <div class="flex min-w-0 flex-col gap-0.5">
                                    <h3 class="font-headline text-title-md text-light-on-surface">{{ $researcher->name }}</h3>
                                    <span class="font-body text-body-md text-light-on-surface-variant">
                                        {{ $researcher->position ?? 'Dosen Peneliti' }} &bull; {{ $researcher->study_program_name }}
                                    </span>
                                </div>
                            </div>

                            <dl class="flex flex-col gap-3 border-t border-light-outline-variant pt-4">
                                <div class="flex flex-col gap-0.5">
                                    <dt class="font-label text-label-sm text-light-outline">NIDN</dt>
                                    <dd class="font-mono text-body-md tabular-nums text-light-on-surface">{{ $researcher->nidn }}</dd>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="font-label text-label-sm text-light-outline">Bidang Keahlian</dt>
                                    <dd class="font-body text-body-md text-light-on-surface-variant">{{ $researcher->expertise }}</dd>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="font-label text-label-sm text-light-outline">Surel</dt>
                                    <dd class="break-all">
                                        <a href="mailto:{{ $researcher->email }}" class="font-body text-body-md text-light-primary transition-colors duration-150 hover:text-tech-blue">{{ $researcher->email }}</a>
                                    </dd>
                                </div>
                            </dl>

                            <div class="flex flex-col gap-2">
                                <a href="{{ route('researchers.show', $researcher->id) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                                    <x-icon name="user" class="h-4 w-4" />
                                    <span>Lihat Profil Peneliti</span>
                                </a>
                                <a href="{{ route('publications.index') }}"
                                   class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-primary hover:text-light-on-primary">
                                    <x-icon name="arrow-left" class="h-4 w-4" />
                                    <span>Kembali ke Daftar Publikasi</span>
                                </a>
                            </div>
                        </section>
                    @else
                        <section class="rounded-md border border-light-outline-variant bg-light-surface p-6">
                            <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-tech-blue">
                                <x-icon name="arrow-left" class="h-4 w-4" />
                                <span>Kembali ke Daftar Publikasi</span>
                            </a>
                        </section>
                    @endif
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <section class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant pb-3">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Publikasi Lain oleh Peneliti</h2>
                        @if ($researcher)
                            <a href="{{ route('researchers.show', $researcher->id) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue">
                                <span>Semua Publikasi Peneliti</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                        @foreach ($related as $item)
                            @include('partials.publication-card', ['publication' => $item])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
