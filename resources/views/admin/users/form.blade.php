@extends('layouts.admin')

@php
    $editing = $user->exists;
@endphp

@section('title', ($editing ? 'Ubah Pengguna' : 'Tambah Pengguna') . ' — Panel Admin ITN')
@section('heading', $editing ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
    <form method="POST"
          action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="mx-auto flex max-w-2xl flex-col gap-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @include('admin.partials.errors')

        <div class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface p-5 md:p-6">
            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label text-label-lg text-light-on-surface">Nama Lengkap <span class="text-light-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('name')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-label-lg text-light-on-surface">Alamat Email <span class="text-light-error">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                @error('email')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="role" class="font-label text-label-lg text-light-on-surface">Role <span class="text-light-error">*</span></label>
                <select id="role" name="role" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — kelola berita, peneliti, dan publikasi</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — akses penuh seluruh modul</option>
                </select>
                @error('role')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-lg text-light-on-surface">
                        {{ $editing ? 'Kata Sandi Baru' : 'Kata Sandi' }}
                        @unless ($editing)<span class="text-light-error">*</span>@endunless
                    </label>
                    <input id="password" name="password" type="password" @required(! $editing) autocomplete="new-password"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                    @if ($editing)
                        <p class="font-body text-label-sm text-light-outline">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                    @endif
                    @error('password')<p class="font-body text-label-sm text-light-error">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="font-label text-label-lg text-light-on-surface">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @required(! $editing) autocomplete="new-password"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container">
                </div>
            </div>
            <p class="font-body text-label-sm text-light-outline">Kata sandi minimal 8 karakter.</p>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-navy-deep">
                <x-icon name="save" class="h-4 w-4" />
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
            </button>
        </div>
    </form>
@endsection
