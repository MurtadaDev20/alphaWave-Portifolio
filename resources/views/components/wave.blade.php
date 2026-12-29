{{-- The wave from the logo: the site's single decorative element. --}}
<svg aria-hidden="true" {{ $attributes->merge(['class' => 'pointer-events-none text-brand-primary']) }} viewBox="0 0 1440 260" preserveAspectRatio="none" fill="none">
    @foreach (range(0, 6) as $i)
        <path vector-effect="non-scaling-stroke" stroke="currentColor" stroke-width="{{ $i === 3 ? 2 : 1 }}" opacity="{{ [0.1, 0.16, 0.26, 0.6, 0.26, 0.16, 0.1][$i] }}"
              d="M0 {{ 90 + $i * 14 }} C 260 {{ 250 - $i * 6 }}, 470 {{ 230 + $i * 3 }}, 740 {{ 130 + $i * 4 }} S 1190 {{ 10 + $i * 9 }}, 1440 {{ 120 - $i * 8 }}" />
    @endforeach
</svg>
