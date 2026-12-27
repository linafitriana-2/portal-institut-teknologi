@extends('layouts.admin')

@php
    $editing = $researcher->exists;
@endphp

@section('title', ($editing ? 'Ubah Peneliti' : 'Tambah Peneliti') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Peneliti' : 'Tambah Peneliti')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.researchers.update', $researcher) : route('admin.researchers.store') }}"
          enctype="multipart/form-data"
          class="mx-auto flex max-w-4xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="grid grid-cols-1 gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6 md:grid-cols-2">
            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label text-label-lg text-light-on-surface">Nama Lengkap &amp; Gelar <span class="text-light-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $researcher->name) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('name')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="nidn" class="font-label text-label-lg text-light-on-surface">NIDN <span class="text-light-error">*</span></label>
                <input id="nidn" name="nidn" type="text" value="{{ old('nidn', $researcher->nidn) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-mono text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('nidn')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="study_program_id" class="font-label text-label-lg text-light-on-surface">Program Studi</label>
                <select id="study_program_id" name="study_program_id"
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    <option value="">— Pilih program studi —</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" @selected((string) old('study_program_id', $researcher->study_program_id) === (string) $program->id)>{{ $program->name }} ({{ $program->degree }})</option>
                    @endforeach
                </select>
                @error('study_program_id')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="position" class="font-label text-label-lg text-light-on-surface">Jabatan Fungsional</label>
                <input id="position" name="position" type="text" value="{{ old('position', $researcher->position) }}" placeholder="Contoh: Lektor Kepala"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('position')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="expertise" class="font-label text-label-lg text-light-on-surface">Bidang Keahlian <span class="text-light-error">*</span></label>
                <input id="expertise" name="expertise" type="text" value="{{ old('expertise', $researcher->expertise) }}" required placeholder="Contoh: Kecerdasan Buatan, Smart Grid"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('expertise')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-label-lg text-light-on-surface">Email <span class="text-light-error">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $researcher->email) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('email')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="bio" class="font-label text-label-lg text-light-on-surface">Biografi Singkat</label>
                <textarea id="bio" name="bio" rows="5"
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('bio', $researcher->bio) }}</textarea>
                @error('bio')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 md:col-span-2">
                <label for="photo" class="font-label text-label-lg text-light-on-surface">Foto Profil</label>
                @if ($researcher->photo_url)
                    <img src="{{ $researcher->photo_url }}" alt="Foto {{ $researcher->name }}" class="h-32 w-32 rounded-md border border-light-outline-variant object-cover">
                @endif
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full max-w-md cursor-pointer rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-body text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-primary file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-light-on-primary">
                <p class="font-body text-label-sm text-light-outline">Format JPG, JPEG, PNG, atau WEBP, maksimal 4 MB.</p>
                @error('photo')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.researchers.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Peneliti' }}</span>
            </button>
        </div>
    </form>
@endsection
