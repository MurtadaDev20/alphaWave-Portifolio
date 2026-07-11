@props([
    'title' => __('messages.empty_states.title'),
    'description' => __('messages.empty_states.description'),
])

<div {{ $attributes->merge(['class' => 'card-tech mx-auto max-w-xl text-center']) }}>
    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-brand-border bg-brand-primary/10 text-brand-glow">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h10M4 17h7" />
        </svg>
    </div>
    <h2 class="mt-5 text-xl font-semibold text-white">{{ $title }}</h2>
    <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $description }}</p>
</div>
