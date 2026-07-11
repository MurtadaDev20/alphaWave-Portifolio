@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'align' => 'center',
])

<div {{ $attributes->merge(['class' => $align === 'right' ? 'max-w-3xl text-right' : 'mx-auto max-w-3xl text-center']) }}>
    @if ($eyebrow)
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.24em] text-brand-glow">{{ $eyebrow }}</p>
    @endif

    <h1 class="text-balance text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">
        {{ $title }}
    </h1>

    @if ($description)
        <p class="mt-5 text-base leading-8 text-brand-muted sm:text-lg">
            {{ $description }}
        </p>
    @endif
</div>
