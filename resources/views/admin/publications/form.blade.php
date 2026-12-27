@extends('layouts.admin')

@php
    $editing = $publication->exists;
@endphp

@section('title', ($editing ? 'Ubah Publikasi' : 'Tambah Publikasi') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Publikasi' : 'Tambah Publikasi')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.publications.update', $publication) : route('admin.publications.store') }}"
          class="mx-auto flex max-w-4xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="grid grid-cols-1 gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6 md:grid-cols-2">
            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="title" class="font-label text-label-lg text-light-on-surface">Judul Publikasi <span class="text-light-error">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $publication->title) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('title')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="researcher_id" class="font-label text-label-lg text-light-on-surface">Peneliti <span class="text-light-error">*</span></label>
                <select id="researcher_id" name="researcher_id" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    <option value="">— Pilih peneliti —</option>
                    @foreach ($researchers as $researcher)
                        <option value="{{ $researcher->id }}" @selected((string) old('researcher_id', $publication->researcher_id) === (string) $researcher->id)>{{ $researcher->name }} ({{ $researcher->nidn }})</option>
                    @endforeach
                </select>
                @error('researcher_id')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="type" class="font-label text-label-lg text-light-on-surface">Jenis Publikasi <span class="text-light-error">*</span></label>
                <select id="type" name="type" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    @foreach (\App\Models\Publication::TYPES as $optionType)
                        <option value="{{ $optionType }}" @selected(old('type', $publication->type) === $optionType)>{{ $optionType }}</option>
                    @endforeach
                </select>
                @error('type')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="year" class="font-label text-label-lg text-light-on-surface">Tahun Terbit <span class="text-light-error">*</span></label>
                <input id="year" name="year" type="number" min="1900" max="2100" value="{{ old('year', $publication->year) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-mono text-body-md tabular-nums text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('year')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="venue" class="font-label text-label-lg text-light-on-surface">Jurnal / Prosiding / Penerbit <span class="text-light-error">*</span></label>
                <input id="venue" name="venue" type="text" value="{{ old('venue', $publication->venue) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('venue')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="publisher" class="font-label text-label-lg text-light-on-surface">Penerbit</label>
                <input id="publisher" name="publisher" type="text" value="{{ old('publisher', $publication->publisher) }}"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('publisher')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="identifier" class="font-label text-label-lg text-light-on-surface">DOI / ISBN / Nomor Identitas</label>
                <input id="identifier" name="identifier" type="text" value="{{ old('identifier', $publication->identifier) }}"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-mono text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('identifier')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="doi_url" class="font-label text-label-lg text-light-on-surface">Tautan DOI</label>
                <input id="doi_url" name="doi_url" type="url" value="{{ old('doi_url', $publication->doi_url) }}" placeholder="https://doi.org/..."
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('doi_url')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="keywords" class="font-label text-label-lg text-light-on-surface">Kata Kunci</label>
                <input id="keywords" name="keywords" type="text" value="{{ old('keywords', $publication->keywords) }}" placeholder="Pisahkan dengan koma, contoh: Smart Grid, Machine Learning"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('keywords')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="abstract" class="font-label text-label-lg text-light-on-surface">Abstrak <span class="text-light-error">*</span></label>
                <textarea id="abstract" name="abstract" rows="8" required
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('abstract', $publication->abstract) }}</textarea>
                @error('abstract')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.publications.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Publikasi' }}</span>
            </button>
        </div>
    </form>
@endsection
