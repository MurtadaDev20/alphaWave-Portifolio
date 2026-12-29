@php
    $fallbackNavItems = [
        ['label' => __('messages.nav.home'), 'route' => 'home'],
        ['label' => __('messages.nav.about'), 'route' => 'about'],
        ['label' => __('messages.nav.services'), 'route' => 'services'],
        ['label' => __('messages.nav.systems'), 'route' => 'systems'],
        ['label' => __('messages.nav.projects'), 'route' => 'projects.index'],
        ['label' => __('messages.nav.hosting'), 'route' => 'hosting'],
        ['label' => __('messages.nav.contact'), 'route' => 'contact'],
    ];

    try {
        $menuItems = \App\Models\Menu::query()
            ->where('location', 'header')
            ->where('is_active', true)
            ->with(['items' => fn ($query) => $query->visible()->ordered()])
            ->first()?->items;

        $navItems = $menuItems?->isNotEmpty()
            ? $menuItems->map(fn ($item) => ['label' => $item->title, 'route' => $item->route_name, 'url' => $item->url, 'target' => $item->target])->all()
            : $fallbackNavItems;
    } catch (Throwable) {
        $navItems = $fallbackNavItems;
    }
@endphp

<header x-data="{ open: false }" x-on:keydown.escape.window="open = false" class="sticky top-0 z-50 border-b border-brand-border bg-brand-dark/95 backdrop-blur">
    <div class="mx-auto flex max-w-[84rem] items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="ALPHA WAVE TECH، الصفحة الرئيسية">
            <x-logo />
        </a>

        <nav class="hidden items-center gap-6 xl:gap-7 xl:flex" aria-label="التنقل الرئيسي">
            @foreach ($navItems as $item)
                @php
                    $href = ! empty($item['route']) && Route::has($item['route']) ? route($item['route']) : safe_url($item['url'] ?? null);
                    $active = ! empty($item['route']) && request()->routeIs($item['route'], str_replace('.index', '.*', $item['route']));
                @endphp
                <a
                    href="{{ $href }}"
                    target="{{ $item['target'] ?? '_self' }}" rel="noopener"
                    class="whitespace-nowrap text-base font-medium transition hover:text-brand-glow {{ $active ? 'text-brand-glow' : 'text-brand-muted' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 xl:flex">
            <x-button href="{{ route('request-project') }}">
                {{ __('messages.nav.request_project') }}
            </x-button>
        </div>

        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-brand-border text-brand-white xl:hidden"
            x-on:click="open = ! open"
            x-bind:aria-expanded="open.toString()"
            aria-controls="mobile-menu"
            aria-label="فتح القائمة"
        >
            <span class="sr-only">القائمة</span>
            <svg x-show="! open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-cloak x-show="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <div
        id="mobile-menu"
        x-cloak
        x-show="open"
        x-transition
        class="border-t border-brand-border bg-brand-dark/95 px-4 pb-5 pt-2 xl:hidden"
    >
        <nav class="grid gap-2" aria-label="تنقل الجوال">
            @foreach ($navItems as $item)
                @php
                    $href = ! empty($item['route']) && Route::has($item['route']) ? route($item['route']) : safe_url($item['url'] ?? null);
                @endphp
                <a href="{{ $href }}" target="{{ $item['target'] ?? '_self' }}" rel="noopener" class="rounded-2xl px-4 py-3 text-base font-medium text-brand-white transition hover:bg-white/5 hover:text-brand-glow">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <x-button href="{{ route('request-project') }}" class="mt-2 w-full">
                {{ __('messages.nav.request_project') }}
            </x-button>
        </nav>
    </div>
</header>
