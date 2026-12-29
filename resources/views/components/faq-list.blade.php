@props(['faqs', 'openFirst' => false])

<div {{ $attributes->merge(['class' => 'divide-y divide-brand-border border-y border-brand-border']) }}>
    @foreach ($faqs as $faq)
        <details class="group" @if ($openFirst && $loop->first) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 text-lg font-semibold text-brand-white hover:text-brand-glow [&::-webkit-details-marker]:hidden">
                {{ $faq->question }}
                <svg class="h-5 w-5 shrink-0 text-brand-primary transition-transform group-open:rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
            </summary>
            <div class="rich max-w-3xl pb-6 leading-8 text-brand-muted">{{ rich_text($faq->answer) }}</div>
        </details>
    @endforeach
</div>
