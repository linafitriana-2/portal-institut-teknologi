@extends('layouts.admin')

@section('title', 'Berita & Pengumuman — Panel Admin ITN')
@section('heading', 'Berita & Pengumuman')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-4 md:p-5">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div class="flex flex-col gap-0.5">
                    <h2 class="font-headline text-title-md text-light-on-surface">Daftar Konten</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Kelola berita kampus dan pengumuman resmi ITN.</p>
                </div>
                <a href="{{ route('admin.posts.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-navy-deep sm:self-auto">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Konten</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 items-end gap-3 md:grid-cols-12">
                <div class="md:col-span-6 lg:col-span-7">
                    <label for="q" class="mb-1.5 block font-label text-label-sm text-light-on-surface-variant">Cari judul, slug, atau kategori</label>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 h-4 w-4 text-light-primary" />
                        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Kata kunci pencarian..."
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-low py-2.5 pl-10 pr-4 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    </div>
                </div>
                <div class="md:col-span-3 lg:col-span-3">
                    <label for="type" class="mb-1.5 block font-label text-label-sm text-light-on-surface-variant">Jenis konten</label>
                    <select id="type" name="type"
                            class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                        <option value="">Semua jenis</option>
                        <option value="berita" @selected($type === 'berita')>Berita</option>
                        <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
                    </select>
                </div>
                <div class="flex items-center gap-2 md:col-span-3 lg:col-span-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari</span>
                    </button>
                    @if ($q !== '' || $type !== '')
                        <a href="{{ route('admin.posts.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low" aria-label="Reset filter">
                            <x-icon name="x-mark" class="h-4 w-4" />
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface">
            @if ($posts->isEmpty())
                <div class="flex flex-col items-center gap-3 p-10 text-center">
                    <x-icon name="search-off" class="h-10 w-10 text-light-outline" />
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Konten Tidak Ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada konten yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('admin.posts.create') }}" class="mt-1 inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Konten</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-light-outline-variant text-left">
                        <thead class="bg-light-surface-container-low">
                            <tr class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Judul</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Jenis</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Kategori</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Terbit</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3">Penulis</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant/70">
                            @foreach ($posts as $post)
                                <tr class="align-top">
                                    <td class="px-4 py-3">
                                        <div class="flex min-w-[220px] flex-col gap-0.5">
                                            <span class="font-label text-label-lg text-light-on-surface">{{ $post->title }}</span>
                                            <span class="font-mono text-mono-sm text-light-outline">{{ $post->slug }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-sm {{ $post->type === 'berita' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-primary-container text-light-on-primary-container' }}">
                                            {{ $post->type === 'berita' ? 'Berita' : 'Pengumuman' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $post->category ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-mono-sm tabular-nums text-light-on-surface-variant">{{ $post->published_date_short }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $post->author }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.posts.edit', $post) }}"
                                               class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container-low">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                <span>Ubah</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini? Tindakan ini tidak dapat dibatalkan.');">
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

        @include('partials.pagination', ['paginator' => $posts, 'ariaLabel' => 'Paginasi daftar konten admin'])
    </div>
@endsection
