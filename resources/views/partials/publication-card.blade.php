@php
    $badgeClass = match ($publication->type) {
        'Jurnal' => 'bg-light-secondary-container text-light-on-secondary-container',
        'Prosiding' => 'bg-light-primary-container text-light-on-primary-container',
        'Buku' => 'bg-success-container text-on-success-container',
        default => 'bg-warning-container text-on-warning-container',
    };
    $researcher = $publication->researcher;
    $detailUrl = route('publications.show', $publication->slug);
@endphp

<article class="flex min-w-0 flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface p-5 transition-colors duration-150 ease-out hover:border-tech-blue sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClass }}">{{ $publication->type }}</span>
            <span class="font-mono text-mono-sm tabular-nums text-light-outline">{{ $publication->year }}</span>
        </div>
        @if ($publication->identifier)
            <span class="break-all font-mono text-mono-sm tabular-nums text-light-outline">{{ $publication->identifier }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-2">
        <h2 class="font-headline text-headline-sm font-semibold text-light-on-surface">
            <a href="{{ $detailUrl }}" class="transition-colors duration-150 hover:text-light-primary">{{ $publication->title }}</a>
        </h2>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
            @if ($researcher)
                <a href="{{ route('researchers.show', $researcher->id) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-150 hover:text-light-primary">
                    <x-icon name="user" class="h-4 w-4 text-tech-blue" />
                    <span>{{ $researcher->name }}</span>
                </a>
            @endif
            <span class="font-body text-body-md text-light-on-surface-variant">{{ $publication->venue }}</span>
        </div>
    </div>

    <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant pt-3">
        <span class="font-label text-label-sm text-light-outline">{{ $researcher?->faculty ?? 'Institut Teknologi Nusantara' }}</span>
        <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 ease-out hover:bg-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue focus-visible:ring-offset-2">
            <span>Lihat Detail</span>
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </footer>
</article>
