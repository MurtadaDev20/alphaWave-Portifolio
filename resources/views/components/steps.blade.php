@props(['steps' => []])

<ol {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-3 lg:grid-cols-5']) }}>
    @foreach ($steps as $step)
        <li class="border-t-2 border-brand-primary/50 pt-4">
            <span class="text-sm text-brand-primary" aria-hidden="true">{{ $loop->iteration }}</span>
            <span class="mt-1 block text-lg font-semibold text-brand-white">{{ $step }}</span>
        </li>
    @endforeach
</ol>
