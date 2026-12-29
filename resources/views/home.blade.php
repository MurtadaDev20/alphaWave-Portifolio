@extends('layouts.app')

{{--
    One idea per screen: who we are, three things we build, how it goes, start.
    Questions, technologies and "why us" have their own pages and are not repeated here.
--}}
@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $cta = $sections['cta'] ?? null;
        $process = $sections['process'] ?? null;
        // Work is shown here only once it has real pictures.
        $showcase = $projects->filter(fn ($item) => $item->cover_url)->take(2);
        $showcase = $showcase->count() === 2 ? $showcase : collect();
    @endphp

    {{-- Tiles that become a wave, a website, a system, a dashboard and a message as the page scrolls. See resources/js/scene.js. --}}
    <div data-scene aria-hidden="true"></div>

    <section data-stop="wave" class="relative z-10 flex min-h-[calc(100svh-4.75rem)] flex-col justify-start overflow-hidden px-4 pt-16 sm:px-6 lg:justify-center lg:px-8 lg:pb-24 lg:pt-0">
        <x-wave class="absolute inset-x-0 bottom-0 h-1/2 w-full" data-scene-fallback />

        <div class="relative mx-auto w-full max-w-7xl">
            <div class="max-w-2xl">
                <h1 class="text-4xl font-bold leading-snug text-brand-white sm:text-5xl sm:leading-snug lg:text-6xl lg:leading-tight" data-enter>
                    {{ $hero?->title ?? 'نحوّل فكرتك إلى نظام رقمي متكامل' }}
                </h1>
                <div class="rich mt-6 max-w-lg text-lg leading-9 text-brand-muted" data-enter style="--i: 1">
                    {{ rich_text($hero?->content ?? 'مواقع وأنظمة إدارية ومتاجر ولوحات تحكم، نبنيها حسب شغلك.') }}
                </div>
                <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4" data-enter style="--i: 2">
                    <x-button href="{{ route('request-project') }}">ابدأ مشروعك</x-button>
                    @if (whatsapp_url())
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="link-quiet">راسلنا واتساب</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @php
        $shapes = ['website-development' => 'website', 'web-systems' => 'system', 'admin-panels' => 'dashboard'];
    @endphp
    @foreach ($services->take(3) as $service)
        <section class="stop relative z-10" data-stop="{{ $shapes[$service->slug] ?? array_values($shapes)[$loop->index] }}">
            <div class="mx-auto w-full max-w-7xl">
                <div class="max-w-md" data-reveal>
                    <h2 class="text-3xl font-bold leading-snug text-brand-white lg:text-5xl lg:leading-tight">{{ $service->name }}</h2>
                    <p class="mt-5 text-lg leading-9 text-brand-muted">{{ $service->short_description }}</p>
                    @if ($loop->last)
                        <a href="{{ route('services') }}" class="link-quiet mt-6">كل الخدمات</a>
                    @endif
                </div>
            </div>
        </section>
    @endforeach

    @if ($showcase->isNotEmpty())
        <section class="section-padding relative z-10 bg-brand-dark">
            <div class="mx-auto max-w-7xl">
                <div data-reveal><x-section-heading :title="$sections['projects']->title ?? 'من أعمالنا'" /></div>
                <div class="mt-12 grid gap-8 md:grid-cols-2">
                    @foreach ($showcase as $item)
                        <div data-reveal><x-project-card :project="$item" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section-padding relative z-10 bg-brand-dark">
            <figure class="mx-auto max-w-3xl" data-reveal>
                <blockquote class="text-2xl leading-relaxed text-brand-white">{{ $testimonials->first()->content }}</blockquote>
                <figcaption class="mt-6 text-brand-muted">{{ collect([$testimonials->first()->client_name, $testimonials->first()->company])->filter()->implode('، ') }}</figcaption>
            </figure>
        </section>
    @endif

    @if ($process)
        <section class="section-padding relative z-10 bg-brand-dark">
            <div class="mx-auto max-w-7xl">
                <div data-reveal><x-section-heading title="من الفكرة إلى التشغيل" /></div>
                <ol class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (['نفهم شغلك' => 'نسمع منك ونكتب المطلوب.', 'نصمم الشاشات' => 'تشوفها وتعدل قبل البرمجة.', 'نبني ونجرب' => 'تتابع التقدم أول بأول.', 'نطلق وندعم' => 'تدريب ومتابعة بعد التسليم.'] as $stepTitle => $stepText)
                        <li data-reveal style="--i: {{ $loop->index }}">
                            <span class="font-brand text-sm font-semibold text-brand-primary" aria-hidden="true">{{ $loop->iteration }}</span>
                            <h3 class="mt-3 text-xl font-semibold text-brand-white">{{ $stepTitle }}</h3>
                            <p class="mt-2 leading-8 text-brand-muted">{{ $stepText }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($cta)
        <section data-stop="message" class="stop-end relative z-10 px-4 pb-28 pt-12 sm:px-6 lg:px-8 lg:pb-32 lg:pt-16">
            <div class="mx-auto max-w-3xl text-center" data-reveal>
                <h2 class="text-3xl font-bold leading-snug text-brand-white lg:text-5xl lg:leading-tight">{{ $cta->title }}</h2>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-4">
                    <x-button href="{{ route('request-project') }}">ابدأ مشروعك</x-button>
                    @if (whatsapp_url())
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="link-quiet">راسلنا واتساب</a>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endsection
