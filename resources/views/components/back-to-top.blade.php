<button
    type="button"
    x-data="{ visible: false }"
    x-on:scroll.window="visible = window.scrollY > 500"
    x-show="visible"
    x-transition
    x-cloak
    x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
    class="fixed bottom-6 left-6 z-40 inline-flex h-12 w-12 items-center justify-center rounded-full border border-brand-border bg-brand-card/90 text-brand-glow shadow-xl backdrop-blur transition hover:border-brand-primary"
    aria-label="{{ __('messages.buttons.back_to_top') }}"
>
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6" />
    </svg>
</button>
