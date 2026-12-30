@props(['size' => 'h-9'])

<span dir="ltr" {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <img src="{{ asset('images/logo-mark-small.webp') }}" width="144" height="75" alt="" class="{{ $size }} w-auto">
    <span class="whitespace-nowrap font-brand text-base font-bold text-brand-white sm:text-lg">ALPHA WAVE <span class="text-brand-primary">TECH</span></span>
</span>
