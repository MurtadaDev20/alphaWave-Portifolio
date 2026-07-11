@php
    $fallbackQuickLinks = [
        ['label' => __('messages.nav.services'), 'route' => 'services'],
        ['label' => __('messages.nav.systems'), 'route' => 'systems'],
        ['label' => __('messages.nav.projects'), 'route' => 'projects.index'],
        ['label' => __('messages.nav.process'), 'route' => 'process'],
        ['label' => __('messages.nav.faqs'), 'route' => 'faqs'],
    ];

    try {
        $menuItems = \App\Models\Menu::query()
            ->where('location', 'footer')
            ->where('is_active', true)
            ->with(['items' => fn ($query) => $query->visible()->ordered()])
            ->first()?->items;

        $quickLinks = $menuItems?->isNotEmpty()
            ? $menuItems->map(fn ($item) => ['label' => $item->title, 'route' => $item->route_name, 'url' => $item->url, 'target' => $item->target])->all()
            : $fallbackQuickLinks;

        $socialLinks = \App\Models\SocialLink::query()->visible()->ordered()->get();
    } catch (Throwable) {
        $quickLinks = $fallbackQuickLinks;
        $socialLinks = collect();
    }

    $email = function_exists('setting') ? setting('contact.email', 'hello@alphawave.tech') : 'hello@alphawave.tech';
    $phone = function_exists('setting') ? setting('contact.phone', '+966 50 000 0000') : '+966 50 000 0000';
@endphp

<footer class="relative z-10 border-t border-brand-border bg-brand-card/60">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <img src="{{ asset('images/logo.svg') }}" alt="{{ __('messages.brand.name') }}" class="h-12 w-auto">
            <p class="mt-5 max-w-xl text-sm leading-7 text-brand-muted">
                {{ __('messages.footer.about') }}
            </p>
        </div>

        <div>
            <h2 class="text-base font-semibold text-white">{{ __('messages.footer.quick_links') }}</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($quickLinks as $link)
                    @php
                        $href = ! empty($link['route']) && Route::has($link['route']) ? route($link['route']) : ($link['url'] ?? '#');
                    @endphp
                    <li>
                        <a href="{{ $href }}" target="{{ $link['target'] ?? '_self' }}" class="text-sm text-brand-muted transition hover:text-brand-glow">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-base font-semibold text-white">{{ __('messages.footer.contact') }}</h2>
            <ul class="mt-4 space-y-3 text-sm text-brand-muted">
                <li>{{ $email }}</li>
                <li dir="ltr" class="text-right">{{ $phone }}</li>
                <li>{{ __('messages.brand.tagline') }}</li>
            </ul>
            <div class="mt-5 flex gap-3">
                @forelse ($socialLinks as $socialLink)
                    <a href="{{ $socialLink->url }}" class="rounded-full border border-brand-border px-3 py-2 text-xs text-brand-muted transition hover:border-brand-primary hover:text-brand-glow" aria-label="{{ $socialLink->platform }}" target="_blank" rel="noopener">
                        {{ strtoupper($socialLink->platform) }}
                    </a>
                @empty
                    <a href="#" class="rounded-full border border-brand-border px-3 py-2 text-xs text-brand-muted transition hover:border-brand-primary hover:text-brand-glow" aria-label="X">X</a>
                    <a href="#" class="rounded-full border border-brand-border px-3 py-2 text-xs text-brand-muted transition hover:border-brand-primary hover:text-brand-glow" aria-label="LinkedIn">IN</a>
                @endforelse
            </div>
        </div>
    </div>

    <div class="border-t border-brand-border px-4 py-5 text-center text-sm text-brand-muted">
        © {{ now()->year }} {{ __('messages.brand.name') }}. {{ __('messages.footer.rights') }}
    </div>
</footer>
