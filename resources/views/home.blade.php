@extends('layouts.app')

@section('title', 'Beranda — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Portal resmi Institut Teknologi Nusantara (ITN): program studi unggulan, fasilitas laboratorium, berita dan pengumuman kampus, serta publikasi dan riset dosen.')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-navy-deep text-light-on-primary">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero_campus.jpg') }}"
                 alt="Gedung kampus modern Institut Teknologi Nusantara"
                 class="h-full w-full object-cover opacity-35">
            <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-light-primary/60"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 md:px-6 md:py-24">
            <div class="flex max-w-3xl flex-col gap-6">
                <div class="inline-flex items-center gap-2 self-start rounded-full border border-tech-blue bg-light-primary px-3 py-1">
                    <x-icon name="badge-check" class="h-3.5 w-3.5 text-light-secondary-container" />
                    <span class="font-label text-label-sm text-light-on-primary">Institusi Unggul Berbasis Riset &amp; Rekayasa</span>
                </div>

                <h1 class="text-balance font-display text-display-lg-mobile text-light-on-primary md:text-display-lg">
                    Membangun Masa Depan Sains dan Teknologi Indonesia
                </h1>

                <p class="max-w-prose text-pretty font-body text-body-lg text-light-surface-container-high">
                    Institut Teknologi Nusantara (ITN) mengintegrasikan pendidikan rekayasa berstandar internasional, laboratorium mutakhir, dan riset terapan untuk melahirkan inovator bangsa.
                </p>

                <div class="flex flex-col items-stretch gap-3 pt-2 sm:flex-row sm:items-center sm:gap-4">
                    <a href="#program-studi"
                       class="inline-flex items-center justify-center gap-2 rounded bg-light-secondary px-6 py-3 font-label text-label-lg text-light-on-secondary transition-colors duration-150 ease-out hover:bg-tech-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary-container focus-visible:ring-offset-2 focus-visible:ring-offset-navy-deep">
                        <span>Jelajahi Program Studi</span>
                        <x-icon name="arrow-down" class="h-4 w-4" />
                    </a>

                    <a href="{{ route('publications.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-navy-deep/80 px-6 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary-container focus-visible:ring-offset-2 focus-visible:ring-offset-navy-deep">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari Publikasi Riset</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Rektor --}}
    <section id="sambutan-rektor" class="border-b border-light-outline-variant bg-light-surface py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-12">
                <div class="md:col-span-4">
                    <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ asset('images/rector_portrait.jpg') }}"
                             alt="Prof. Dr. Ir. Bambang Sutrisno, M.Sc., Rektor Institut Teknologi Nusantara"
                             loading="lazy"
                             class="aspect-[3/4] w-full object-cover">
                    </div>
                </div>

                <div class="flex flex-col gap-5 md:col-span-8">
                    <div class="flex flex-col gap-2">
                        <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Sambutan Rektor</span>
                        <h2 class="text-balance font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                            Menjawab Tantangan Industri Global Melalui Inovasi Akademik
                        </h2>
                    </div>

                    <div class="flex max-w-prose flex-col gap-4">
                        <p class="text-pretty font-body text-body-lg text-light-on-surface-variant">
                            Selamat datang di portal resmi Institut Teknologi Nusantara. Di tengah transformasi digital dan transisi energi global, perguruan tinggi teknik dituntut untuk tidak hanya mentransfer pengetahuan, tetapi juga menciptakan solusi nyata melalui riset interdisipliner.
                        </p>
                        <p class="text-pretty font-body text-body-md text-light-on-surface-variant">
                            Melalui kolaborasi erat bersama mitra industri, lembaga riset nasional, dan universitas terkemuka dunia, ITN berkomitmen mencetak lulusan berintegritas tinggi yang siap memimpin inovasi teknologi di tingkat nasional maupun internasional.
                        </p>
                    </div>

                    <div class="flex flex-col gap-0.5 border-t border-light-outline-variant pt-4">
                        <span class="font-headline text-title-md text-light-on-surface">Prof. Dr. Ir. Bambang Sutrisno, M.Sc.</span>
                        <span class="font-body text-body-md text-light-on-surface-variant">Rektor Institut Teknologi Nusantara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="border-b border-light-outline-variant bg-light-surface-container-low py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 flex max-w-2xl flex-col gap-2">
                <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Arah Strategis</span>
                <h2 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                    Visi &amp; Misi Institusi
                </h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
                <article class="flex h-full flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6 md:p-8">
                    <header class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-primary-container text-light-on-primary-container">
                            <x-icon name="eye" class="h-5 w-5" />
                        </span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Visi ITN 2035</h3>
                    </header>
                    <p class="text-pretty font-body text-body-lg text-light-on-surface-variant">
                        Menjadi institut teknologi berkelas dunia yang unggul dalam pendidikan rekayasa, riset terapan, dan inovasi berkelanjutan bagi kemajuan peradaban serta daya saing bangsa.
                    </p>
                </article>

                <article class="flex h-full flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6 md:p-8">
                    <header class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-secondary-container text-light-on-secondary-container">
                            <x-icon name="flag" class="h-5 w-5" />
                        </span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Misi Utama</h3>
                    </header>
                    <ul class="flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
                        <li class="flex items-start gap-2.5">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                            <span>Menyelenggarakan pendidikan tinggi teknologi yang adaptif terhadap perkembangan industri 5.0.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                            <span>Mengembangkan penelitian unggulan dan publikasi ilmiah bereputasi internasional.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                            <span>Menerapkan hasil inovasi teknologi untuk pemberdayaan masyarakat dan industri nasional.</span>
                        </li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="border-b border-light-outline-variant bg-light-surface py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Akademik</span>
                    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                        Program Studi Unggulan
                    </h2>
                </div>
                <div class="flex max-w-md flex-col gap-3 md:items-end">
                    <p class="font-body text-body-md text-light-on-surface-variant md:text-right">
                        Kurikulum terakreditasi nasional yang memadukan teori rekayasa mendalam dan praktik laboratorium industri.
                    </p>
                    <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue">
                        <span>Lihat Semua Program Studi</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($studyPrograms as $program)
                    @php
                        $degreeClass = $program->degree === 'D4'
                            ? 'bg-light-secondary-container text-light-on-secondary-container'
                            : 'bg-light-primary-container text-light-on-primary-container';
                        $accreditationClass = $program->accreditation === 'Unggul'
                            ? 'bg-success-container text-on-success-container'
                            : 'bg-light-secondary-container text-light-on-secondary-container';
                    @endphp
                    <article class="flex h-full flex-col justify-between gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6 transition-colors duration-150 ease-out hover:border-tech-blue">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-mono text-mono-sm {{ $degreeClass }}">{{ $program->degree }}</span>
                                <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $accreditationClass }}">
                                    {{ $program->accreditation === 'Unggul' ? 'Akreditasi Unggul' : 'Akreditasi ' . $program->accreditation }}
                                </span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        </div>
                        <span class="font-label text-label-sm text-light-outline">{{ $program->faculty }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="border-b border-light-outline-variant bg-light-surface-container-low py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="flex max-w-2xl flex-col gap-2">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Infrastruktur Riset</span>
                    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                        Fasilitas &amp; Laboratorium
                    </h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue md:self-auto">
                    <span>Lihat Semua Fasilitas</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface">
                        @if ($facility->image_url)
                            <img src="{{ $facility->image_url }}"
                                 alt="{{ $facility->name }}"
                                 loading="lazy"
                                 class="aspect-video w-full object-cover">
                        @else
                            <div class="flex aspect-video w-full items-center justify-center bg-light-surface-container text-light-outline">
                                <x-icon name="building" class="h-10 w-10" />
                            </div>
                        @endif
                        <div class="flex flex-col gap-2 p-6">
                            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman Terbaru --}}
    <section id="berita-pengumuman" class="border-b border-light-outline-variant bg-light-surface py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="flex flex-col gap-6 lg:col-span-7">
                    <div class="flex items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Berita Terbaru</h2>
                        <a href="{{ route('posts.index') }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-sm text-light-secondary transition-colors duration-150 hover:text-tech-blue">
                            <span>Lihat Semua</span>
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <div class="flex flex-col gap-4">
                        @foreach ($latestBerita as $post)
                            @php
                                $postUrl = route('posts.show', $post->slug);
                            @endphp
                            <article class="group flex min-w-0 flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 ease-out hover:border-tech-blue sm:flex-row">
                                <a href="{{ $postUrl }}" class="block aspect-[16/9] w-full shrink-0 overflow-hidden rounded bg-light-surface-container sm:aspect-[4/3] sm:w-36" tabindex="-1" aria-hidden="true">
                                    @if ($post->thumbnail_url)
                                        <img src="{{ $post->thumbnail_url }}"
                                             alt="{{ $post->title }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                                    @else
                                        <span class="flex h-full w-full items-center justify-center text-light-outline">
                                            <x-icon name="newspaper" class="h-8 w-8" />
                                        </span>
                                    @endif
                                </a>
                                <div class="flex min-w-0 flex-1 flex-col gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-mono-sm tabular-nums text-light-outline">{{ $post->published_date }}</span>
                                        @if ($post->category)
                                            <span class="font-label text-label-sm text-light-secondary">{{ $post->category }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-headline text-title-md font-semibold text-light-on-surface">
                                        <a href="{{ $postUrl }}" class="transition-colors duration-150 group-hover:text-light-primary">{{ $post->title }}</a>
                                    </h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $post->excerpt_text }}</p>
                                    <a href="{{ $postUrl }}" class="mt-auto inline-flex items-center gap-1 self-start font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue">
                                        <span>Baca Selengkapnya</span>
                                        <x-icon name="arrow-right" class="h-4 w-4" />
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-6 lg:col-span-5">
                    <div class="flex items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman Terbaru</h2>
                        <a href="{{ route('announcements.index') }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-sm text-light-secondary transition-colors duration-150 hover:text-tech-blue">
                            <span>Lihat Semua</span>
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <div class="flex flex-col gap-3">
                        @foreach ($latestPengumuman as $post)
                            <a href="{{ route('announcements.show', $post->slug) }}"
                               class="group flex flex-col gap-1.5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-4 transition-colors duration-150 ease-out hover:border-tech-blue hover:bg-light-surface">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono text-mono-sm tabular-nums text-light-primary">{{ $post->published_date_short }}</span>
                                    @if ($post->category)
                                        <span class="font-label text-label-sm text-light-secondary">{{ $post->category }}</span>
                                    @endif
                                </div>
                                <h3 class="font-headline text-title-md text-light-on-surface transition-colors duration-150 group-hover:text-light-primary">
                                    {{ $post->title }}
                                </h3>
                            </a>
                        @endforeach
                    </div>

                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                        <span>Lihat Semua Pengumuman</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Cuplikan Publikasi & Riset Dosen Terbaru --}}
    <section class="bg-light-surface-container-low py-14 md:py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="flex max-w-2xl flex-col gap-2">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Repositori Ilmiah</span>
                    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">
                        Publikasi &amp; Riset Dosen Terbaru
                    </h2>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('researchers.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container">
                        <x-icon name="users" class="h-4 w-4" />
                        <span>Direktori Peneliti</span>
                    </a>
                    <a href="{{ route('publications.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep">
                        <span>Lihat Semua Publikasi</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
                @foreach ($latestPublications as $publication)
                    @include('partials.publication-card', ['publication' => $publication])
                @endforeach
            </div>
        </div>
    </section>
@endsection
