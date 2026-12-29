@extends('layouts.app')

@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $about = $sections['about'] ?? null;
        $whyUs = $sections['why_us'] ?? null;
        $process = $sections['process'] ?? null;
        $cta = $sections['cta'] ?? null;
    @endphp

    <section class="relative overflow-hidden px-4 pb-28 pt-12 sm:px-6 lg:px-8 lg:pb-44 lg:pt-20">
        <x-wave class="absolute inset-x-0 bottom-0 h-40 w-full lg:h-64" />

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <h1 class="text-4xl font-bold leading-snug text-brand-white sm:text-5xl sm:leading-snug lg:text-6xl lg:leading-tight">
                    {{ $hero?->title ?? 'نحوّل فكرتك إلى نظام رقمي متكامل' }}
                </h1>
                <div class="rich mt-6 max-w-xl text-lg leading-9 text-brand-muted">
                    {{ rich_text($hero?->content ?? 'مواقع وأنظمة إدارية ومتاجر ولوحات تحكم، نبنيها حسب شغلك.') }}
                </div>
                <x-section-buttons :buttons="$hero?->buttons" class="mt-9" />

                @if ($counters->isNotEmpty())
                    <dl class="mt-12 flex flex-wrap gap-x-10 gap-y-6">
                        @foreach ($counters as $counter)
                            <div class="flex flex-col-reverse">
                                <dt class="text-sm text-brand-muted">{{ $counter->label }}</dt>
                                <dd class="text-3xl font-bold text-brand-glow"><bdi>{{ $counter->value }}{{ $counter->suffix }}</bdi></dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <x-system-preview />
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="section-padding border-t border-brand-border bg-brand-card">
            <div class="mx-auto max-w-7xl">
                <x-section-heading :title="$sections['services']->title ?? 'خدمات تقنية متكاملة'" :description="$sections['services']->content ?? null" />
                <div class="mt-10 grid gap-x-10 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <div class="flex gap-4 border-t border-brand-border py-6">
                            <x-tech-icon :name="$service->icon ?? 'cpu-chip'" class="mt-1 h-7 w-7" />
                            <div>
                                <h3 class="text-lg font-semibold text-brand-white">{{ $service->name }}</h3>
                                <p class="mt-2 leading-7 text-brand-muted">{{ $service->short_description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <x-button href="{{ route('services') }}" variant="secondary" class="mt-8">كل الخدمات</x-button>
            </div>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section class="section-padding">
            <div class="mx-auto max-w-7xl">
                <x-section-heading :title="$sections['projects']->title ?? 'نماذج من أعمالنا'" :description="$sections['projects']->content ?? null" />
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects->take(3) as $featuredProject)
                        <x-project-card :project="$featuredProject" />
                    @endforeach
                </div>
                <x-button href="{{ route('projects.index') }}" variant="secondary" class="mt-8">كل المشاريع</x-button>
            </div>
        </section>
    @endif

    @if ($systems->isNotEmpty())
        <section class="section-padding border-y border-brand-border bg-brand-card">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[0.8fr_1.2fr]">
                <div>
                    <x-section-heading :title="$sections['systems']->title ?? 'أنظمة جاهزة للتخصيص'" :description="$sections['systems']->content ?? null" />
                    <x-button href="{{ route('systems') }}" variant="secondary" class="mt-8">كل الأنظمة</x-button>
                </div>
                <ul class="grid content-start gap-3 sm:grid-cols-2">
                    @foreach ($systems as $system)
                        <li class="flex items-center gap-4 rounded-xl bg-brand-dark px-5 py-4">
                            <x-tech-icon :name="$system->icon ?? 'squares-2x2'" class="h-6 w-6" />
                            <span class="font-medium text-brand-white">{{ $system->name }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($about || $whyUs)
        <section class="section-padding">
            <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-2">
                <div>
                    <x-section-heading :title="$about?->title ?? $whyUs?->title" :description="$about?->content ?? $whyUs?->content" />
                    <x-button href="{{ route('about') }}" variant="secondary" class="mt-8">تعرف علينا أكثر</x-button>
                </div>
                <dl class="grid content-start gap-x-10 gap-y-8 sm:grid-cols-2">
                    @foreach (($whyUs?->settings['items'] ?? []) as $item)
                        <div>
                            <dt class="text-lg font-semibold text-brand-glow">{{ $item['title'] ?? '' }}</dt>
                            <dd class="mt-2 leading-7 text-brand-muted">{{ $item['description'] ?? '' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    @if (filled($process?->settings['steps'] ?? null))
        <section class="section-padding pt-0 lg:pt-0">
            <div class="mx-auto max-w-7xl">
                <x-section-heading :title="$process->title" :description="$process->content" />
                <x-steps :steps="$process->settings['steps']" class="mt-10" />
            </div>
        </section>
    @endif

    @if ($technologies->isNotEmpty())
        <section class="section-padding pt-0 lg:pt-0">
            <div class="mx-auto max-w-7xl">
                <x-section-heading :title="$sections['technologies']->title ?? 'تقنيات موثوقة'" :description="$sections['technologies']->content ?? null" />
                <ul class="mt-8 flex flex-wrap gap-2" dir="ltr">
                    @foreach ($technologies as $technology)
                        <li class="chip">{{ $technology->name }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section-padding border-t border-brand-border bg-brand-card">
            <div class="mx-auto max-w-7xl">
                <x-section-heading :title="$sections['testimonials']->title ?? 'ماذا يقول عملاؤنا؟'" />
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="rounded-2xl bg-brand-dark p-6">
                            <blockquote class="leading-8 text-brand-white">{{ $testimonial->content }}</blockquote>
                            <figcaption class="mt-4 text-sm text-brand-muted">{{ collect([$testimonial->client_name, $testimonial->company])->filter()->implode('، ') }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section class="section-padding border-t border-brand-border">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[0.7fr_1.3fr]">
                <div>
                    <x-section-heading :title="$sections['faqs']->title ?? 'أسئلة شائعة'" :description="$sections['faqs']->content ?? null" />
                    <x-button href="{{ route('faqs') }}" variant="secondary" class="mt-8">كل الأسئلة</x-button>
                </div>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    @if ($cta)
        <section class="section-padding bg-brand-primary text-brand-dark">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-3xl font-bold leading-snug lg:text-4xl">{{ $cta->title }}</h2>
                    <div class="rich mt-3 max-w-2xl text-lg leading-8">{{ rich_text($cta->content) }}</div>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="{{ route('request-project') }}" class="inline-flex min-h-[3rem] items-center rounded-xl bg-brand-dark px-6 py-3 font-semibold text-brand-white transition-colors hover:bg-brand-card">طلب مشروع</a>
                    @if (whatsapp_url())
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="inline-flex min-h-[3rem] items-center rounded-xl border-2 border-brand-dark px-6 py-3 font-semibold transition-colors hover:bg-brand-dark hover:text-brand-white">تواصل واتساب</a>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endsection
