@props(['project', 'eager' => false])

@php
    // Projects without a picture get the icon of their field instead of a repeated title.
    $icon = [
        'ecommerce' => 'shopping-cart',
        'education-systems' => 'academic-cap',
        'medical-systems' => 'heart',
        'operational-systems' => 'cube',
        'admin-systems' => 'chart-bar',
    ][$project->category?->slug] ?? 'computer-desktop';
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-brand-primary/10']) }}>
    @if ($project->cover_url)
        <img src="{{ $project->cover_url }}" alt="{{ $project->name }}" loading="{{ $eager ? 'eager' : 'lazy' }}" class="h-full w-full object-cover object-top">
    @else
        <div class="flex h-full items-center justify-center"><x-tech-icon :name="$icon" class="h-14 w-14" /></div>
    @endif
</div>
