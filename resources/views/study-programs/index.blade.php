@extends('layouts.app')

@section('title', 'Program Studi — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Daftar lengkap program studi Institut Teknologi Nusantara (ITN) beserta jenjang, akreditasi, fakultas, dan deskripsi singkat.')

@section('content')
    <x-page-hero
        eyebrow="Akademik"
        title="Program Studi"
        description="Kurikulum terakreditasi nasional yang memadukan teori rekayasa mendalam dan praktik laboratorium industri untuk membentuk lulusan siap kerja dan siap riset."
        icon="academic-cap"
    />

    <section class="bg-light-surface-container-low py-8 md:py-12">
        <div class="mx-auto max-w-7xl px-4 md:px-6">
            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-light-primary-container text-light-on-primary-container">
                        <x-icon name="academic-cap" class="h-5 w-5" />
                    </span>
                    <div class="flex flex-col">
                        <span class="font-mono text-headline-md tabular-nums text-light-on-surface">{{ $studyPrograms->count() }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Program Studi Aktif</span>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-light-secondary-container text-light-on-secondary-container">
                        <x-icon name="building" class="h-5 w-5" />
                    </span>
                    <div class="flex flex-col">
                        <span class="font-mono text-headline-md tabular-nums text-light-on-surface">{{ $facultyCount }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Fakultas Penyelenggara</span>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-success-container text-on-success-container">
                        <x-icon name="badge-check" class="h-5 w-5" />
                    </span>
                    <div class="flex flex-col">
                        <span class="font-mono text-headline-md tabular-nums text-light-on-surface">{{ $studyPrograms->where('accreditation', 'Unggul')->count() }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Program Terakreditasi Unggul</span>
                    </div>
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
                    <article class="flex h-full flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface p-6 transition-colors duration-150 ease-out hover:border-tech-blue hover:shadow-sm">
                        <div class="flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-mono text-mono-sm {{ $degreeClass }}">{{ $program->degree }}</span>
                                <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $accreditationClass }}">
                                    {{ $program->accreditation === 'Unggul' ? 'Akreditasi Unggul' : 'Akreditasi ' . $program->accreditation }}
                                </span>
                            </div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $program->name }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        </div>

                        <ul class="flex flex-col gap-2">
                            @foreach ($program->highlights ?? [] as $highlight)
                                <li class="flex items-start gap-2 font-body text-body-md text-light-on-surface-variant">
                                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-tech-blue" />
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto flex flex-col gap-2 border-t border-light-outline-variant pt-4">
                            <span class="font-label text-label-sm text-light-outline">{{ $program->faculty ?? 'Institut Teknologi Nusantara' }}</span>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-body text-body-md text-light-on-surface-variant">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="clock" class="h-4 w-4 text-light-outline" />
                                    <span>{{ $program->duration ?? '—' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm tabular-nums">
                                    <x-icon name="document-text" class="h-4 w-4 text-light-outline" />
                                    <span>{{ $program->credits ?? '—' }} SKS</span>
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-md border border-light-outline-variant bg-light-surface p-6 md:flex-row md:items-center md:p-8">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Ingin mengetahui jadwal penerimaan mahasiswa baru?</h2>
                    <p class="max-w-2xl font-body text-body-md text-light-on-surface-variant">
                        Informasi seleksi masuk, jadwal pendaftaran, dan pengumuman akademik lainnya tersedia pada kanal pengumuman resmi ITN.
                    </p>
                </div>
                <a href="{{ route('announcements.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep">
                    <span>Lihat Pengumuman Resmi</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>
@endsection
