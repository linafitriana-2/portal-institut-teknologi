@extends('layouts.app')

@section('title', 'Login Admin — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Halaman login admin Portal Institut Teknologi Nusantara.')

@section('content')
    <section class="bg-light-surface-container-low py-16 md:py-24">
        <div class="mx-auto max-w-lg px-4 md:px-6">
            <div class="flex flex-col items-center gap-5 rounded-md border border-light-outline-variant bg-light-surface p-6 text-center md:p-10">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container">
                    <x-icon name="lock" class="h-6 w-6" />
                </span>
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Panel Administrasi</span>
                    <h1 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">Login Admin</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Halaman login dan panel administrasi (Berita, Pengumuman, Program Studi, Fasilitas, Peneliti, Publikasi, dan Manajemen Pengguna) akan diaktifkan pada tahap pengembangan backend.
                    </p>
                </div>
                <div class="flex w-full flex-col gap-3 pt-2 sm:flex-row sm:justify-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </a>
                    <a href="{{ route('publications.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                        <span>Lihat Publikasi</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
