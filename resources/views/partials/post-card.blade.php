@php
    $isBerita = $post->type === 'berita';
    $detailRoute = $isBerita ? 'posts.show' : 'announcements.show';
    $detailUrl = route($detailRoute, $post->slug);
    $badgeClass = $isBerita
        ? 'bg-light-secondary-container text-light-on-secondary-container'
        : 'bg-light-primary-container text-light-on-primary-container';
    $typeLabel = $isBerita ? 'Berita' : 'Pengumuman';
@endphp

<article class="group flex h-full min-w-0 flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface transition-colors duration-150 ease-out hover:border-tech-blue hover:shadow-sm">
    <a href="{{ $detailUrl }}" class="block aspect-[16/9] w-full overflow-hidden bg-light-surface-container" tabindex="-1" aria-hidden="true">
        @if ($post->thumbnail_url)
            <img src="{{ $post->thumbnail_url }}"
                 alt="{{ $post->title }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
        @else
            <span class="flex h-full w-full items-center justify-center bg-light-surface-container-low text-light-outline">
                <x-icon name="newspaper" class="h-10 w-10" />
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-3 p-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClass }}">{{ $typeLabel }}</span>
            @if ($post->category)
                <span class="font-label text-label-sm text-light-secondary">{{ $post->category }}</span>
            @endif
            <span class="ml-auto font-mono text-mono-sm tabular-nums text-light-outline">{{ $post->published_date_short }}</span>
        </div>

        <h3 class="font-headline text-title-md font-semibold text-light-on-surface">
            <a href="{{ $detailUrl }}" class="transition-colors duration-150 group-hover:text-light-primary">
                {{ $post->title }}
            </a>
        </h3>

        <p class="font-body text-body-md text-light-on-surface-variant">{{ $post->excerpt_text }}</p>

        <div class="mt-auto flex items-center justify-between gap-3 border-t border-light-outline-variant/70 pt-3">
            <span class="font-label text-label-sm text-light-outline">{{ $post->author }}</span>
            <a href="{{ $detailUrl }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-tech-blue">
                <span>Baca Selengkapnya</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</article>
