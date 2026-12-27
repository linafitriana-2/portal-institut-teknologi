@extends('layouts.app')

@section('title', 'Login Admin — Institut Teknologi Nusantara (ITN)')
@section('meta_description', 'Halaman login panel administrasi Portal Institut Teknologi Nusantara.')

@section('content')
    <section class="bg-light-surface-container-low py-12 md:py-20">
        <div class="mx-auto max-w-md px-4 md:px-6">
            <div class="flex flex-col gap-6 rounded-md border border-light-outline-variant bg-light-surface p-6 shadow-sm md:p-8">
                <div class="flex flex-col items-center gap-3 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container">
                        <x-icon name="lock" class="h-6 w-6" />
                    </span>
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary">Panel Administrasi</span>
                        <h1 class="font-headline text-headline-lg-mobile text-light-on-surface md:text-headline-lg">Login Admin</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Masuk dengan akun admin atau editor untuk mengelola konten Portal ITN.
                        </p>
                    </div>
                </div>

                @if (session('status'))
                    <div role="status" class="rounded border border-success/30 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded border border-light-error/30 bg-light-error-container px-4 py-3 font-body text-body-md text-light-on-error-container">
                        <ul class="flex list-disc flex-col gap-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label text-label-lg text-light-on-surface">Alamat Email</label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="nama@itn.ac.id"
                               class="w-full rounded border border-light-outline bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container @error('email') border-light-error @enderror">
                        @error('email')
                            <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="font-label text-label-lg text-light-on-surface">Kata Sandi</label>
                        <input id="password"
                               name="password"
                               type="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full rounded border border-light-outline bg-light-surface-container-low px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-tech-blue focus:bg-light-surface focus:outline-none focus:ring-2 focus:ring-light-secondary-container @error('password') border-light-error @enderror">
                        @error('password')
                            <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface-variant">
                        <input type="checkbox"
                               name="remember"
                               value="1"
                               @checked(old('remember'))
                               class="h-4 w-4 rounded border-light-outline text-light-primary focus:ring-tech-blue">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue focus-visible:ring-offset-2">
                        <x-icon name="lock" class="h-4 w-4" />
                        <span>Masuk ke Panel Admin</span>
                    </button>
                </form>

                <div class="border-t border-light-outline-variant pt-4 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
