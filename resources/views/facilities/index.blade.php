@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Fasilitas kampus dan laboratorium Institut Teknologi Nusantara (ITN) untuk mendukung pembelajaran, praktikum, dan riset terapan.')

@section('content')
    <x-page-hero
        eyebrow="Infrastruktur Riset"
        title="Fasilitas Kampus"
        description="Laboratorium mutakhir, pusat riset, perpustakaan digital, dan ruang kolaborasi yang menunjang pembelajaran berbasis praktik serta pengembangan inovasi."
        icon="building-library"
    />

    <section class="bg-light-surface-container-low py-8 md:py-12">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Fasilitas &amp; Laboratorium</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Seluruh fasilitas dikelola untuk mendukung kegiatan praktikum mahasiswa, penelitian dosen, dan kolaborasi dengan mitra industri.
                    </p>
                </div>
                <span class="shrink-0 font-mono text-mono-sm tabular-nums text-light-outline">{{ $facilities->count() }} Fasilitas Terdaftar</span>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface transition-colors duration-150 ease-out hover:border-tech-blue hover:shadow-sm">
                        <div class="aspect-video w-full overflow-hidden bg-light-surface-container">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}"
                                     alt="{{ $facility->name }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center text-light-outline">
                                    <x-icon name="building" class="h-10 w-10" />
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col gap-4 p-6">
                            <div class="flex flex-col gap-2">
                                @if ($facility->category)
                                    <span class="inline-flex w-fit items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">
                                        {{ $facility->category }}
                                    </span>
                                @endif
                                <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                            </div>

                            <ul class="flex flex-col gap-2">
                                @foreach ($facility->highlights ?? [] as $highlight)
                                    <li class="flex items-start gap-2 font-body text-body-md text-light-on-surface-variant">
                                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($facility->location)
                                <div class="mt-auto flex items-start gap-2 border-t border-light-outline-variant pt-4 font-body text-body-md text-light-on-surface-variant">
                                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-light-outline" />
                                    <span>{{ $facility->location }}</span>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
