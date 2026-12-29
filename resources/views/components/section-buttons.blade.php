@props(['buttons' => []])

<div {{ $attributes->merge(['class' => 'flex flex-wrap gap-3']) }}>
    @foreach ($buttons ?? [] as $button)
        @php
            $url = (string) ($button['url'] ?? '');
            // WhatsApp buttons always follow the number saved in settings.
            $href = match (true) {
                ! empty($button['route']) && Route::has($button['route']) => route($button['route']),
                str_contains($url, 'wa.me/') => whatsapp_url() ?? safe_url($url),
                default => safe_url($url),
            };
            $external = str_starts_with($href, 'http') && ! str_starts_with($href, url('/'));
        @endphp
        @continue($href === '#' || blank($button['label'] ?? null))
        <x-button :href="$href" :variant="$button['variant'] ?? $button['style'] ?? 'primary'" :target="$external ? '_blank' : null" :rel="$external ? 'noopener' : null">{{ $button['label'] }}</x-button>
    @endforeach
</div>
