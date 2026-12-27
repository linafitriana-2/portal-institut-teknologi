@extends('layouts.admin')

@php
    $editing = $studyProgram->exists;
@endphp

@section('title', ($editing ? 'Ubah Program Studi' : 'Tambah Program Studi') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Program Studi' : 'Tambah Program Studi')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store') }}"
          class="mx-auto flex max-w-4xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="grid grid-cols-1 gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6 md:grid-cols-2">
            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="name" class="font-label text-label-lg text-light-on-surface">Nama Program Studi <span class="text-light-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $studyProgram->name) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('name')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="degree" class="font-label text-label-lg text-light-on-surface">Jenjang <span class="text-light-error">*</span></label>
                <select id="degree" name="degree" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    @foreach (\App\Models\StudyProgram::DEGREES as $degree)
                        <option value="{{ $degree }}" @selected(old('degree', $studyProgram->degree) === $degree)>{{ $degree }}</option>
                    @endforeach
                </select>
                @error('degree')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="accreditation" class="font-label text-label-lg text-light-on-surface">Akreditasi <span class="text-light-error">*</span></label>
                <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $studyProgram->accreditation) }}" required placeholder="Contoh: Unggul atau Baik Sekali"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('accreditation')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="faculty" class="font-label text-label-lg text-light-on-surface">Fakultas</label>
                <input id="faculty" name="faculty" type="text" value="{{ old('faculty', $studyProgram->faculty) }}"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('faculty')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="duration" class="font-label text-label-lg text-light-on-surface">Masa Studi</label>
                    <input id="duration" name="duration" type="text" value="{{ old('duration', $studyProgram->duration) }}" placeholder="8 Semester"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    @error('duration')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="credits" class="font-label text-label-lg text-light-on-surface">Jumlah SKS</label>
                    <input id="credits" name="credits" type="number" min="1" max="200" value="{{ old('credits', $studyProgram->credits) }}" placeholder="144"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-mono text-body-md tabular-nums text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    @error('credits')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="description" class="font-label text-label-lg text-light-on-surface">Deskripsi <span class="text-light-error">*</span></label>
                <textarea id="description" name="description" rows="5" required
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('description', $studyProgram->description) }}</textarea>
                @error('description')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="highlights" class="font-label text-label-lg text-light-on-surface">Keunggulan</label>
                <textarea id="highlights" name="highlights" rows="4" placeholder="Satu keunggulan per baris"
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">{{ old('highlights', implode("\n", $studyProgram->highlights ?? [])) }}</textarea>
                <p class="font-body text-label-sm text-light-outline">Tulis satu keunggulan pada setiap baris.</p>
                @error('highlights')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span>
            </button>
        </div>
    </form>
@endsection
