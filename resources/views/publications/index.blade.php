@extends('layouts.app')

@section('title', 'Publikasi & Riset Dosen — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Cari publikasi dan riset dosen Institut Teknologi Nusantara (ITN) berdasarkan judul, nama dosen, kata kunci, tahun terbit, dan jenis publikasi.')

@section('content')
    <section class="relative overflow-hidden border-b border-dark-outline-variant bg-navy-deep py-12 text-light-on-primary md:py-16">
        <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-tech-blue/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/4 h-64 w-64 rounded-full bg-light-primary/40 blur-3xl"></div>
        </div>

        <div class="relative mx-auto flex max-w-7xl flex-col gap-4 px-4 md:px-6">
            <div class="inline-flex items-center gap-2 self-start rounded-full border border-tech-blue bg-light-primary px-3 py-1">
                <x-icon name="beaker" class="h-3.5 w-3.5 text-light-secondary-container" />
                <span class="font-label text-label-sm text-light-on-primary">Repositori Riset &amp; Inovasi ITN</span>
            </div>
            <h1 class="text-balance font-headline text-headline-lg-mobile text-light-on-primary md:text-display-lg">
                Publikasi &amp; Riset Dosen
            </h1>
            <p class="max-w-2xl text-pretty font-body text-body-lg text-light-surface-container-high">
                Telusuri artikel jurnal ilmiah, prosiding konferensi internasional, dan buku ajar karya dosen peneliti Institut Teknologi Nusantara.
            </p>
        </div>
    </section>

    <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 md:px-6">
        <form method="GET" action="{{ route('publications.index') }}" class="rounded-md border-2 border-tech-blue bg-light-surface p-5 shadow-lg md:p-7">
            <div class="mb-4 flex flex-col justify-between gap-2 border-b border-light-outline-variant pb-3 sm:flex-row sm:items-center">
                <div class="flex items-center gap-2">
                    <x-icon name="search" class="h-5 w-5 text-tech-blue" />
                    <h2 class="font-headline text-title-md text-light-on-surface">Pencarian Cepat Publikasi &amp; Riset Dosen</h2>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Filter berdasarkan judul, dosen, tahun, atau jenis</span>
            </div>

            <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-12">
                <div class="md:col-span-5">
                    <label for="q" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Cari Judul atau Nama Dosen</label>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 h-4 w-4 text-light-primary" />
                        <input id="q"
                               name="q"
                               type="search"
                               value="{{ $q }}"
                               placeholder="Contoh: Smart Grid, Hendra Wijaya..."
                               class="w-full rounded border border-light-outline bg-light-surface-container-low py-3 pl-10 pr-4 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="tahun" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Tahun</label>
                    <select id="tahun"
                            name="tahun"
                            @change="$el.form.requestSubmit()"
                            class="w-full rounded border border-light-outline bg-light-surface-container-low px-3 py-3 font-body text-body-md tabular-nums text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $optionYear)
                            <option value="{{ $optionYear }}" @selected((string) $year === (string) $optionYear)>{{ $optionYear }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="jenis" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Jenis Publikasi</label>
                    <select id="jenis"
                            name="jenis"
                            @change="$el.form.requestSubmit()"
                            class="w-full rounded border border-light-outline bg-light-surface-container-low px-3 py-3 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                        <option value="">Semua Jenis</option>
                        @foreach ($types as $optionType)
                            <option value="{{ $optionType }}" @selected($type === $optionType)>{{ $optionType }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue focus-visible:ring-offset-2">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari</span>
                    </button>
                </div>
            </div>

            @if ($hasFilters)
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant pt-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-label text-label-sm text-light-outline">Filter aktif:</span>
                        @if ($q !== '')
                            <span class="inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-on-primary-container">Kata kunci: {{ $q }}</span>
                        @endif
                        @if ($year !== '')
                            <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-mono text-mono-sm tabular-nums text-light-on-secondary-container">Tahun: {{ $year }}</span>
                        @endif
                        @if ($type !== '')
                            <span class="inline-flex items-center rounded-full bg-light-surface-container px-3 py-1 font-label text-label-sm text-light-on-surface-variant">Jenis: {{ $type }}</span>
                        @endif
                    </div>
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary transition-colors duration-150 hover:text-tech-blue">
                        <x-icon name="x-mark" class="h-3.5 w-3.5" />
                        <span>Reset Filter</span>
                    </a>
                </div>
            @endif
        </form>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 md:px-6 md:py-12">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <p class="font-body text-body-md tabular-nums text-light-on-surface-variant">
                Menampilkan {{ $publications->count() }} dari {{ $totalFiltered }} publikasi ditemukan
                @if ($hasFilters)
                    <span class="text-light-outline">(total {{ $totalAll }} publikasi)</span>
                @endif
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-mono text-mono-sm text-light-outline">Diurutkan: Terbaru</span>
                <a href="{{ route('researchers.index') }}"
                   class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-3 py-1.5 font-label text-label-sm text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                    <x-icon name="users" class="h-3.5 w-3.5" />
                    <span>Direktori Peneliti</span>
                </a>
            </div>
        </div>

        @if ($publications->isNotEmpty())
            <div class="flex flex-col gap-4">
                @foreach ($publications as $publication)
                    @include('partials.publication-card', ['publication' => $publication])
                @endforeach
            </div>

            @include('partials.pagination', [
                'paginator' => $publications,
                'ariaLabel' => 'Paginasi publikasi',
            ])
        @else
            <div class="flex flex-col items-center gap-3 rounded-md border border-light-outline-variant bg-light-surface p-10 text-center">
                <x-icon name="search-off" class="h-10 w-10 text-light-outline" />
                <h2 class="font-headline text-headline-sm text-light-on-surface">Publikasi Tidak Ditemukan</h2>
                <p class="max-w-md font-body text-body-md text-light-on-surface-variant">
                    Tidak ada publikasi yang sesuai dengan kata kunci atau filter yang Anda pilih. Coba ubah filter tahun atau jenis publikasi.
                </p>
                <a href="{{ route('publications.index') }}" class="mt-2 inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Lihat Semua Publikasi</span>
                </a>
            </div>
        @endif
    </section>
@endsection
