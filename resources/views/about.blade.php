@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.about')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.about')"
                :description="$page?->content ?? 'نبذة تأسيسية عن ALPHAWAVE TECH، رؤيتنا، وطريقة بناء حلول تقنية قابلة للنمو.'"
            />

            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                <article class="card-tech">
                    <h2 class="text-2xl font-semibold text-white">{{ $aboutSection?->title ?? 'من نحن' }}</h2>
                    <p class="mt-5 leading-9 text-brand-muted">{{ $aboutSection?->content ?? setting('general.about_long', '') }}</p>
                </article>
                <article class="card-tech">
                    <h2 class="text-2xl font-semibold text-white">{{ $whyUsSection?->title ?? 'لماذا نحن؟' }}</h2>
                    <div class="mt-5 grid gap-4">
                        @foreach (($whyUsSection?->settings['items'] ?? []) as $item)
                            <div class="rounded-2xl border border-brand-border bg-white/5 p-4">
                                <h3 class="font-semibold text-brand-glow">{{ $item['title'] }}</h3>
                                <p class="mt-2 leading-7 text-brand-muted">{{ $item['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>

            <div class="mt-16">
                <x-section-heading title="فريق العمل" description="فريق متعدد التخصصات يجمع التحليل، التصميم، التطوير، والتشغيل." />
                <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($teamMembers as $member)
                        <article class="card-tech text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-brand-primary/10 text-2xl font-bold text-brand-glow">
                                {{ mb_substr($member->name, 0, 1) }}
                            </div>
                            <h2 class="mt-5 text-xl font-semibold text-white">{{ $member->name }}</h2>
                            <p class="mt-2 text-brand-muted">{{ $member->job_title }}</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                @foreach (($member->skills ?? []) as $skill)
                                    <span class="rounded-full border border-brand-border px-3 py-1 text-xs text-brand-muted">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
