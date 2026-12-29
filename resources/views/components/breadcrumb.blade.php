@props([
    'items' => [],
])

<nav {{ $attributes->merge(['class' => 'text-sm text-brand-muted']) }} aria-label="مسار الصفحة">
    <ol class="flex flex-wrap items-center gap-2">
        <li>
            <a href="{{ route('home') }}" class="transition hover:text-brand-glow">{{ __('messages.nav.home') }}</a>
        </li>
        @foreach ($items as $item)
            <li class="text-brand-primary/60" aria-hidden="true">/</li>
            <li>
                @if (! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="transition hover:text-brand-glow">{{ $item['label'] }}</a>
                @else
                    <span class="text-brand-white">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
