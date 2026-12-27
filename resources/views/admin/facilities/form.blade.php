@extends('layouts.admin')

@php
    $editing = $facility->exists;
@endphp

@section('title', ($editing ? 'Ubah Fasilitas' : 'Tambah Fasilitas') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
          enctype="multipart/form-data"
          class="mx-auto flex max-w-4xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="grid grid-cols-1 gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6 md:grid-cols-2">
            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="name" class="font-label text-label-lg text-light-on-surface">Nama Fasilitas <span class="text-light-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('name')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="category" class="font-label text-label-lg text-light-on-surface">Kategori</label>
                <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" placeholder="Contoh: Laboratorium Riset"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('category')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="location" class="font-label text-label-lg text-light-on-surface">Lokasi</label>
                <input id="location" name="location" type="text" value="{{ old('location', $facility->location) }}" placeholder="Contoh: Gedung Riset Terpadu, Lantai 3"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('location')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="description" class="font-label text-label-lg text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
                <textarea id="description" name="description" rows="5" required
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('description', $facility->description) }}</textarea>
                @error('description')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="highlights" class="font-label text-label-lg text-light-on-surface">Fitur Unggulan</label>
                <textarea id="highlights" name="highlights" rows="4" placeholder="Satu fitur per baris"
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('highlights', implode("\n", $facility->highlights ?? [])) }}</textarea>
                <p class="font-body text-label-sm text-light-outline">Tulis satu fitur unggulan pada setiap baris.</p>
                @error('highlights')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 md:col-span-2">
                <label for="image" class="font-label text-label-lg text-light-on-surface">Foto Fasilitas</label>
                @if ($facility->image_url)
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-40 w-full max-w-sm rounded border border-light-outline-variant object-cover">
                @endif
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full max-w-md cursor-pointer rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-body text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-primary file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-light-on-primary">
                <p class="font-body text-label-sm text-light-outline">Format JPG, JPEG, PNG, atau WEBP, maksimal 4 MB.</p>
                @error('image')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
            </button>
        </div>
    </form>
@endsection
