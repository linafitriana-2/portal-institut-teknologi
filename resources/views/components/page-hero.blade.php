@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'icon' => null,
])

<section class="relative overflow-hidden border-b border-dark-outline-variant bg-navy-deep text-light-on-primary">
    <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
        <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-tech-blue/20 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/4 h-64 w-64 rounded-full bg-light-primary/40 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-12 md:px-6 md:py-16">
        <div class="flex max-w-3xl flex-col gap-4">
            @if ($eyebrow)
                <div class="inline-flex items-center gap-2 self-start rounded-full border border-tech-blue bg-light-primary px-3 py-1">
                    @if ($icon)
                        <x-icon :name="$icon" class="h-3.5 w-3.5 text-light-secondary-container" />
                    @endif
                    <span class="font-label text-label-sm text-light-on-primary">{{ $eyebrow }}</span>
                </div>
            @endif

            <h1 class="text-balance font-headline text-headline-lg-mobile md:text-display-lg">{{ $title }}</h1>

            @if ($description)
                <p class="max-w-2xl text-pretty font-body text-body-lg text-light-surface-container-high">{{ $description }}</p>
            @endif

            {{ $slot ?? '' }}
        </div>
    </div>
</section>
