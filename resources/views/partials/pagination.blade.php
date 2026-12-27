@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [];

        if ($last <= 7) {
            $pages = range(1, $last);
        } else {
            $pages[] = 1;
            $start = max(2, $current - 1);
            $end = min($last - 1, $current + 1);

            if ($start > 2) {
                $pages[] = '...';
            }

            for ($i = $start; $i <= $end; $i++) {
                $pages[] = $i;
            }

            if ($end < $last - 1) {
                $pages[] = '...';
            }

            $pages[] = $last;
        }
    @endphp

    <nav aria-label="{{ $ariaLabel ?? 'Paginasi' }}" class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-light-outline-variant pt-6 sm:flex-row">
        <div>
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-high px-4 py-2 font-label text-label-lg text-light-outline" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                    <span class="sr-only sm:hidden">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                    <span class="sr-only sm:hidden">Sebelumnya</span>
                </a>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-center gap-2 tabular-nums">
            @foreach ($pages as $page)
                @if ($page === '...')
                    <span class="px-1 font-body text-body-md text-light-outline" aria-hidden="true">&hellip;</span>
                @elseif ($page === $current)
                    <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-primary font-label text-label-lg text-light-on-primary">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="inline-flex h-9 w-9 items-center justify-center rounded border border-light-outline-variant bg-light-surface font-label text-label-lg text-light-on-surface transition-colors duration-150 hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue">{{ $page }}</a>
                @endif
            @endforeach
        </div>

        <div>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tech-blue">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <span class="sr-only sm:hidden">Berikutnya</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="inline-flex cursor-not-allowed items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-high px-4 py-2 font-label text-label-lg text-light-outline" aria-disabled="true">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <span class="sr-only sm:hidden">Berikutnya</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
