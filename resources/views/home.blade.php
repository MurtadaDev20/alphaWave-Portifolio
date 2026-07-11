@extends('layouts.app')

@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $about = $sections['about'] ?? null;
        $whyUs = $sections['why_us'] ?? null;
        $process = $sections['process'] ?? null;
        $cta = $sections['cta'] ?? null;
    @endphp

    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-80 network-bg opacity-20"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <div class="mb-6 flex items-center gap-3">
                    <img src="{{ asset('images/logo-icon.svg') }}" alt="ALPHAWAVE TECH" class="h-12 w-12">
                    <div>
                        <p class="text-lg font-bold tracking-[0.2em] text-white">ALPHAWAVE</p>
                        <p class="text-sm font-semibold tracking-[0.35em] text-brand-primary">TECH</p>
                    </div>
                </div>
                <h1 class="text-balance text-3xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $hero?->title ?? 'نحوّل فكرتك إلى نظام رقمي متكامل' }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-9 text-brand-muted">
                    {{ $hero?->content ?? 'نصنع أنظمة إلكترونية متكاملة وليست مجرد مواقع، مع تجربة عربية احترافية وبنية تقنية قابلة للنمو.' }}
                </p>
                <div class="mt-9 flex flex-wrap gap-4">
                    @foreach (($hero?->buttons ?? []) as $button)
                        @php
                            $href = isset($button['route']) && Route::has($button['route']) ? route($button['route']) : ($button['url'] ?? '#');
                        @endphp
                        <x-button :href="$href" :variant="$button['variant'] ?? 'primary'">{{ $button['label'] }}</x-button>
                    @endforeach
                </div>
            </div>

            <div class="card-tech relative overflow-hidden">
                <div class="absolute inset-0 network-bg opacity-30"></div>
                <div class="relative">
                    <img src="{{ asset('images/logo-icon.svg') }}" alt="" class="h-16 w-16">
                    <h2 class="mt-8 text-2xl font-semibold text-white">{{ $hero?->subtitle ?? 'نصنع أنظمة إلكترونية... وليس مجرد مواقع' }}</h2>
                    <p class="mt-4 leading-8 text-brand-muted">
                        نقدم حلولاً برمجية مبتكرة تلبي احتياجات عملك، مع فريق محترف يركز على الجودة لتحقيق أهدافك الرقمية.
                    </p>
                    <div class="mt-8 grid grid-cols-2 gap-3 text-center sm:grid-cols-3">
                        @foreach ($counters as $counter)
                            <div class="rounded-2xl border border-brand-border bg-white/5 p-4">
                                <span class="block text-2xl font-bold text-brand-glow">{{ $counter->value }}{{ $counter->suffix }}</span>
                                <span class="text-xs text-brand-muted">{{ $counter->label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding pt-0">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <x-section-heading align="right" :eyebrow="$about?->subtitle" :title="$about?->title" :description="$about?->content" />
                <x-button href="{{ route('about') }}" variant="secondary" class="mt-8">تعرف علينا أكثر</x-button>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach (($about?->settings['points'] ?? []) as $point)
                    <div class="card-tech">
                        <span class="text-2xl font-bold text-brand-glow">0{{ $loop->iteration }}</span>
                        <p class="mt-3 font-semibold text-white">{{ $point }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$sections['services']->title ?? 'خدمات تقنية متكاملة'" :description="$sections['services']->content ?? null" />
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article class="card-tech group transition duration-300 hover:-translate-y-1 hover:border-brand-primary/40 hover:shadow-[0_0_40px_rgba(85,200,120,0.12)]">
                        <div class="mb-5 inline-flex rounded-2xl bg-brand-primary/10 p-3">
                            <x-tech-icon :name="$service->icon ?? 'cpu-chip'" class="h-7 w-7" />
                        </div>
                        <h2 class="text-xl font-semibold text-white">{{ $service->name }}</h2>
                        <p class="mt-4 leading-8 text-brand-muted">{{ $service->short_description }}</p>
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <x-button href="{{ route('services') }}" variant="secondary">عرض جميع الخدمات</x-button>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$sections['systems']->title ?? 'أنظمة جاهزة للتخصيص'" :description="$sections['systems']->content ?? null" />
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($systems as $system)
                    <article class="card-tech group transition duration-300 hover:-translate-y-1 hover:border-brand-primary/40">
                        <x-tech-icon :name="$system->icon ?? 'squares-2x2'" class="h-6 w-6" />
                        <h2 class="mt-3 text-lg font-semibold text-white">{{ $system->name }}</h2>
                        <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $system->short_description }}</p>
                        <a href="{{ route('request-project') }}" class="mt-4 inline-flex text-sm font-semibold text-brand-glow opacity-0 transition group-hover:opacity-100">اطلب نظاماً مشابهاً</a>
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <x-button href="{{ route('systems') }}" variant="secondary">عرض كل الأنظمة</x-button>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$sections['projects']->title ?? 'نماذج من أعمالنا'" :description="$sections['projects']->content ?? null" />
            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <article class="card-tech">
                        <div class="mb-5 flex h-40 items-center justify-center rounded-2xl bg-[radial-gradient(circle_at_top,rgba(85,200,120,0.25),transparent_60%),#07150E] p-6 text-center">
                            <span class="text-xl font-bold text-brand-glow">{{ $project->name }}</span>
                        </div>
                        <h2 class="text-xl font-semibold text-white">{{ $project->name }}</h2>
                        <p class="mt-3 leading-8 text-brand-muted">{{ $project->short_description }}</p>
                        <a href="{{ route('projects.show', $project) }}" class="mt-5 inline-flex text-sm font-semibold text-brand-glow">عرض دراسة الحالة</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$whyUs?->title" :description="$whyUs?->content" />
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach (($whyUs?->settings['items'] ?? []) as $item)
                    <article class="card-tech">
                        <h2 class="text-xl font-semibold text-white">{{ $item['title'] }}</h2>
                        <p class="mt-3 leading-7 text-brand-muted">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$process?->title" :description="$process?->content" />
            <div class="mt-12 grid gap-4 md:grid-cols-3">
                @foreach (($process?->settings['steps'] ?? []) as $step)
                    <div class="card-tech">
                        <span class="text-sm font-bold text-brand-glow">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="mt-3 text-lg font-semibold text-white">{{ $step }}</h2>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-section-heading :title="$sections['technologies']->title ?? 'تقنيات موثوقة'" :description="$sections['technologies']->content ?? null" />
            <div class="mt-12 flex flex-wrap justify-center gap-3">
                @foreach ($technologies as $technology)
                    <span class="rounded-full border border-brand-border bg-white/5 px-5 py-3 text-sm font-semibold text-brand-muted">{{ $technology->name }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding" x-data="{ active: 0 }">
        <div class="mx-auto max-w-5xl">
            <x-section-heading :title="$sections['testimonials']->title ?? 'ماذا يقول عملاؤنا؟'" :description="$sections['testimonials']->content ?? null" />
            <div class="card-tech mt-12">
                @foreach ($testimonials as $testimonial)
                    <blockquote x-show="active === {{ $loop->index }}" x-transition class="text-center">
                        <p class="text-xl leading-10 text-white">“{{ $testimonial->content }}”</p>
                        <footer class="mt-6 text-brand-muted">{{ $testimonial->company }} - {{ $testimonial->rating }}/5</footer>
                    </blockquote>
                @endforeach
                <div class="mt-8 flex justify-center gap-2">
                    @foreach ($testimonials as $testimonial)
                        <button type="button" x-on:click="active = {{ $loop->index }}" class="h-2.5 w-8 rounded-full bg-brand-primary/30" x-bind:class="{ 'bg-brand-primary': active === {{ $loop->index }} }" aria-label="عرض رأي {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-4xl">
            <x-section-heading :title="$sections['faqs']->title ?? 'أسئلة شائعة'" :description="$sections['faqs']->content ?? null" />
            <div class="mt-12 space-y-4">
                @foreach ($faqs as $faq)
                    <div class="card-tech" x-data="{ open: false }">
                        <button type="button" class="flex w-full items-center justify-between gap-4 text-right" x-on:click="open = ! open">
                            <span class="text-lg font-semibold text-white">{{ $faq->question }}</span>
                            <span class="text-brand-glow">+</span>
                        </button>
                        <p x-show="open" x-transition class="mt-4 leading-8 text-brand-muted">{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-5xl rounded-[2rem] border border-brand-border bg-brand-primary/10 p-8 text-center shadow-[0_0_80px_rgba(85,200,120,0.12)] lg:p-14">
            <h2 class="text-3xl font-bold text-white lg:text-5xl">{{ $cta?->title ?? 'جاهز لتحويل فكرتك إلى نظام؟' }}</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-8 text-brand-muted">{{ $cta?->content }}</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                @foreach (($cta?->buttons ?? []) as $button)
                    @php
                        $href = isset($button['route']) && Route::has($button['route']) ? route($button['route']) : ($button['url'] ?? '#');
                    @endphp
                    <x-button :href="$href" :variant="$button['variant'] ?? 'primary'">{{ $button['label'] }}</x-button>
                @endforeach
            </div>
        </div>
    </section>
@endsection
