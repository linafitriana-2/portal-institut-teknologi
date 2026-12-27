@extends('layouts.app')

@section('title', 'Peneliti & Dosen — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Direktori dosen peneliti Institut Teknologi Nusantara (ITN) beserta NIDN, bidang keahlian, program studi, dan publikasi ilmiah.')

@section('content')
    <x-page-hero
        eyebrow="Direktori Riset"
        title="Peneliti & Dosen"
        description="Kenali dosen peneliti Institut Teknologi Nusantara, bidang keahlian mereka, serta kontribusi ilmiah di bidang sains dan teknologi terapan."
        icon="users"
    />

    <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 md:px-6">
        <form method="GET" action="{{ route('researchers.index') }}" class="rounded-md border border-light-outline-variant bg-light-surface p-5 shadow-sm md:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Cari Nama, NIDN, atau Bidang Keahlian</label>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 h-4 w-4 text-light-primary" />
                        <input id="q"
                               name="q"
                               type="search"
                               value="{{ $q }}"
                               placeholder="Contoh: Kecerdasan Buatan, Smart Grid, Hendra..."
                               class="w-full rounded border border-light-outline bg-light-surface-container-low py-3 pl-10 pr-4 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue focus-visible:ring-offset-2">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari</span>
                    </button>
                    @if ($q !== '')
                        <a href="{{ route('researchers.index') }}" class="inline-flex items-center justify-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-4 py-3 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                            <x-icon name="x-mark" class="h-4 w-4" />
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 md:px-6 md:py-12">
        <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <p class="font-body text-body-md tabular-nums text-light-on-surface-variant">
                Menampilkan {{ $researchers->count() }} dari {{ $totalFiltered }} peneliti ditemukan
                @if ($q !== '')
                    <span class="text-light-outline">(total {{ $totalAll }} peneliti)</span>
                @endif
            </p>
            <span class="font-mono text-mono-sm text-light-outline">Diurutkan: Nama Peneliti</span>
        </div>

        @if ($researchers->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($researchers as $researcher)
                    <article class="flex h-full min-w-0 flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6 transition-colors duration-150 ease-out hover:border-tech-blue hover:shadow-sm">
                        <div class="flex items-start gap-4">
                            @if (! empty($researcher['photo']))
                                <img src="{{ asset($researcher['photo']) }}"
                                     alt="Foto {{ $researcher['name'] }}"
                                     loading="lazy"
                                     class="h-16 w-16 shrink-0 rounded-full border border-light-outline-variant object-cover">
                            @else
                                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-light-outline-variant bg-light-primary-container font-headline text-headline-sm text-light-on-primary-container">
                                    {{ $researcher['initials'] ?? 'ITN' }}
                                </span>
                            @endif
                            <div class="flex min-w-0 flex-col gap-0.5">
                                <h2 class="break-words font-headline text-title-md font-semibold text-light-on-surface">
                                    <a href="{{ route('researchers.show', $researcher['id']) }}" class="transition-colors duration-150 hover:text-light-primary">{{ $researcher['name'] }}</a>
                                </h2>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $researcher['position'] }}</span>
                                <span class="font-label text-label-sm text-light-secondary">{{ $researcher['study_program'] }}</span>
                            </div>
                        </div>

                        <dl class="flex flex-col gap-2.5 rounded border border-light-outline-variant bg-light-surface-container-low p-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <dt class="font-label text-label-sm text-light-outline">NIDN</dt>
                                <dd class="font-mono text-mono-sm tabular-nums text-light-on-surface">{{ $researcher['nidn'] }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="font-label text-label-sm text-light-outline">Bidang Keahlian</dt>
                                <dd class="font-body text-body-md text-light-on-surface-variant">{{ $researcher['expertise'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-md text-light-on-surface-variant">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="building-library" class="h-4 w-4 text-light-outline" />
                                    <span>{{ $researcher['faculty'] }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-light-primary-container px-2.5 py-0.5 font-mono text-mono-sm tabular-nums text-light-on-primary-container">
                                    {{ $researcher['publication_count'] }} publikasi
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 border-t border-light-outline-variant pt-3">
                                <a href="{{ route('researchers.show', $researcher['id']) }}"
                                   class="inline-flex flex-1 items-center justify-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                                    <span>Lihat Profil</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('publications.index', ['q' => $researcher['name']]) }}"
                                   class="inline-flex items-center justify-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                                    <span>Publikasi</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @include('partials.pagination', [
                'paginator' => $researchers,
                'ariaLabel' => 'Paginasi peneliti',
            ])
        @else
            <div class="mx-auto flex max-w-md flex-col items-center gap-3 rounded-md border border-light-outline-variant bg-light-surface p-10 text-center">
                <x-icon name="search-off" class="h-10 w-10 text-light-outline" />
                <h2 class="font-headline text-headline-sm text-light-on-surface">Peneliti Tidak Ditemukan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Tidak ada peneliti yang sesuai dengan kata kunci yang Anda masukkan. Coba gunakan kata kunci lain atau reset pencarian.
                </p>
                <a href="{{ route('researchers.index') }}" class="mt-2 inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Lihat Semua Peneliti</span>
                </a>
            </div>
        @endif
    </section>
@endsection
