@props(['size' => 'h-9'])

<span dir="ltr" {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <img src="{{ asset('images/logo-mark.webp') }}" width="320" height="166" alt="" class="{{ $size }} w-auto">
    <span class="whitespace-nowrap font-brand text-base font-bold text-brand-white sm:text-lg">ALPHA WAVE <span class="text-brand-primary">TECH</span></span>
</span>
