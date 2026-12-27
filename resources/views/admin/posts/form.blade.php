@extends('layouts.admin')

@php
    $editing = $post->exists;
@endphp

@section('title', ($editing ? 'Ubah Konten' : 'Tambah Konten') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Konten' : 'Tambah Konten')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          enctype="multipart/form-data"
          class="mx-auto flex max-w-4xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="grid grid-cols-1 gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 lg:grid-cols-12 md:p-6">
            <div class="flex flex-col gap-1.5 lg:col-span-8">
                <label for="title" class="font-label text-label-lg text-light-on-surface">Judul <span class="text-light-error">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('title')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 lg:col-span-4">
                <label for="type" class="font-label text-label-lg text-light-on-surface">Jenis Konten <span class="text-light-error">*</span></label>
                <select id="type" name="type" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                    <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
                </select>
                @error('type')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 lg:col-span-6">
                <label for="category" class="font-label text-label-lg text-light-on-surface">Kategori</label>
                <input id="category" name="category" type="text" value="{{ old('category', $post->category) }}" placeholder="Contoh: Prestasi, Akademik, Kerja Sama"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('category')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 lg:col-span-6">
                <label for="published_at" class="font-label text-label-lg text-light-on-surface">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="datetime-local"
                       value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('published_at')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 lg:col-span-12">
                <label for="excerpt" class="font-label text-label-lg text-light-on-surface">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="600" placeholder="Ringkasan singkat yang tampil pada kartu berita/pengumuman (opsional)."
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 lg:col-span-12">
                <label for="content" class="font-label text-label-lg text-light-on-surface">Isi Konten <span class="text-light-error">*</span></label>
                <textarea id="content" name="content" rows="12" required placeholder="Tulis isi konten di sini. Pisahkan antar paragraf dengan baris kosong."
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('content', $post->content) }}</textarea>
                @error('content')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 lg:col-span-12">
                <label for="thumbnail" class="font-label text-label-lg text-light-on-surface">Gambar Sampul</label>
                @if ($post->thumbnail_url)
                    <img src="{{ $post->thumbnail_url }}" alt="Gambar sampul saat ini" class="h-40 w-full max-w-sm rounded border border-light-outline-variant object-cover">
                @endif
                <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full max-w-md cursor-pointer rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-body text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-primary file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-light-on-primary">
                <p class="font-body text-label-sm text-light-outline">Format JPG, JPEG, PNG, atau WEBP, maksimal 4 MB. Biarkan kosong untuk mempertahankan gambar saat ini.</p>
                @error('thumbnail')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Konten' }}</span>
            </button>
        </div>
    </form>
@endsection
