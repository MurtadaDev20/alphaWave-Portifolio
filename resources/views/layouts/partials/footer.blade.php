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

    // Legal pages sit in the bottom line, away from the links people look for.
    [$legalLinks, $quickLinks] = collect($quickLinks)->partition(fn ($link) => in_array($link['route'] ?? null, ['privacy', 'terms'], true));

    $email = setting('contact.email');
    $phone = setting('contact.phone');
    $platforms = ['instagram' => 'انستغرام', 'facebook' => 'فيسبوك', 'youtube' => 'يوتيوب', 'linkedin' => 'لينكدإن', 'x' => 'إكس', 'tiktok' => 'تيك توك', 'telegram' => 'تلغرام'];
@endphp

<footer class="relative z-10 border-t border-brand-border bg-brand-dark">
    <div class="mx-auto grid max-w-[84rem] gap-10 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <x-logo />
            <p class="mt-5 max-w-md leading-7 text-brand-muted">
                {{ setting('general.about_short', __('messages.footer.about')) }}
            </p>
        </div>

        <div>
            <h2 class="text-base font-semibold text-brand-white">{{ __('messages.footer.quick_links') }}</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($quickLinks as $link)
                    @php
                        $href = ! empty($link['route']) && Route::has($link['route']) ? route($link['route']) : safe_url($link['url'] ?? null);
                    @endphp
                    <li>
                        <a href="{{ $href }}" target="{{ $link['target'] ?? '_self' }}" class="text-brand-muted transition hover:text-brand-glow">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-base font-semibold text-brand-white">{{ __('messages.footer.contact') }}</h2>
            <ul class="mt-4 space-y-3 text-brand-muted">
                @if (whatsapp_url())
                    <li><a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="transition hover:text-brand-glow">واتساب</a></li>
                @endif
                @if ($phone)
                    <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="transition hover:text-brand-glow"><bdi dir="ltr">{{ $phone }}</bdi></a></li>
                @endif
                @if ($email)
                    <li><a href="mailto:{{ $email }}" class="transition hover:text-brand-glow">{{ $email }}</a></li>
                @endif
                @foreach ($socialLinks as $socialLink)
                    <li><a href="{{ safe_url($socialLink->url) }}" target="_blank" rel="noopener" class="transition hover:text-brand-glow">{{ $platforms[strtolower($socialLink->platform)] ?? $socialLink->platform }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 px-4 py-6 text-sm text-brand-muted">
        <span>© {{ now()->year }} {{ setting('general.company_name_en', 'ALPHA WAVE TECH') }}. {{ setting('general.copyright', 'جميع الحقوق محفوظة') }}</span>
        @foreach ($legalLinks as $link)
            <a href="{{ route($link['route']) }}" class="transition hover:text-brand-glow">{{ $link['label'] }}</a>
        @endforeach
    </div>
</footer>
