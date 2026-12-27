@extends('layouts.admin')

@section('title', 'Fasilitas — Panel Admin ITN')
@section('heading', 'Fasilitas Kampus')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-4 md:p-5">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div class="flex flex-col gap-0.5">
                    <h2 class="font-headline text-title-md text-light-on-surface">Daftar Fasilitas</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Kelola laboratorium, pusat riset, dan fasilitas kampus lainnya.</p>
                </div>
                <a href="{{ route('admin.facilities.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep sm:self-auto">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Fasilitas</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block font-label text-label-sm text-light-on-surface-variant">Cari nama, kategori, atau lokasi</label>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 h-4 w-4 text-light-primary" />
                        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Contoh: Laboratorium atau Gedung Riset"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-low py-2.5 pl-10 pr-4 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep sm:flex-none">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari</span>
                    </button>
                    @if ($q !== '')
                        <a href="{{ route('admin.facilities.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low" aria-label="Reset pencarian">
                            <x-icon name="x-mark" class="h-4 w-4" />
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface">
            @if ($facilities->isEmpty())
                <div class="flex flex-col items-center gap-3 p-10 text-center">
                    <x-icon name="search-off" class="h-10 w-10 text-light-outline" />
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Fasilitas Tidak Ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('admin.facilities.create') }}" class="mt-1 inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Fasilitas</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-light-outline-variant text-left">
                        <thead class="bg-light-surface-container-low">
                            <tr class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Fasilitas</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Kategori</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Lokasi</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant/70">
                            @foreach ($facilities as $facility)
                                <tr class="align-top">
                                    <td class="px-4 py-3">
                                        <div class="flex min-w-[220px] items-center gap-3">
                                            @if ($facility->image_url)
                                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-11 w-16 shrink-0 rounded border border-light-outline-variant object-cover">
                                            @else
                                                <span class="flex h-11 w-16 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container text-light-outline">
                                                    <x-icon name="building" class="h-5 w-5" />
                                                </span>
                                            @endif
                                            <div class="flex min-w-0 flex-col gap-0.5">
                                                <span class="font-label text-label-lg text-light-on-surface">{{ $facility->name }}</span>
                                                <span class="font-mono text-mono-sm text-light-outline">{{ $facility->slug }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $facility->category ?: '—' }}</td>
                                    <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant"><span class="block min-w-[160px]">{{ $facility->location ?: '—' }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.facilities.edit', $facility) }}"
                                               class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container-low">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                <span>Ubah</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded border border-light-error/40 px-2.5 py-1.5 font-label text-label-sm text-light-error hover:bg-light-error-container">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @include('partials.pagination', ['paginator' => $facilities, 'ariaLabel' => 'Paginasi daftar fasilitas admin'])
    </div>
@endsection
