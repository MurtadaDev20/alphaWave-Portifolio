@props([
    'title' => null,
    'description' => null,
    'level' => 'h2',
])

<div {{ $attributes->merge(['class' => 'max-w-3xl']) }}>
    <{{ $level }} class="font-bold leading-snug text-brand-white {{ $level === 'h1' ? 'text-3xl sm:text-4xl lg:text-5xl lg:leading-tight' : 'text-2xl sm:text-3xl lg:text-4xl lg:leading-snug' }}">{{ $title }}</{{ $level }}>

    @if (filled($description))
        <div class="rich mt-4 max-w-2xl text-base leading-8 text-brand-muted sm:text-lg">{{ rich_text($description) }}</div>
    @endif
</div>
