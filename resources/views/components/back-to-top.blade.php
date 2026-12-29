<button
    type="button"
    x-data="{ visible: false }"
    x-on:scroll.window="visible = window.scrollY > 500"
    x-show="visible"
    x-transition
    x-cloak
    x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
    class="fixed bottom-6 right-5 z-40 hidden h-12 w-12 items-center justify-center rounded-full border border-brand-border bg-brand-card text-brand-glow transition-colors hover:border-brand-primary sm:inline-flex"
    aria-label="{{ __('messages.buttons.back_to_top') }}"
>
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6" />
    </svg>
</button>
