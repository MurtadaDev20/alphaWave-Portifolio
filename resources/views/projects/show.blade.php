@extends('layouts.app')

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[
                ['label' => __('messages.pages.projects'), 'url' => route('projects.index')],
                ['label' => $project->name],
            ]" class="mb-8" />
            <x-section-heading level="h1" :title="$project->name" :description="$project->short_description" />

            <x-project-cover :project="$project" eager class="mt-10 rounded-2xl {{ $project->cover_url ? 'aspect-[16/9] lg:aspect-[21/9]' : 'h-44' }}" />

            <div class="mt-12 grid gap-12 lg:grid-cols-[1.4fr_0.6fr]">
                <div class="space-y-10">
                    @foreach (['نظرة عامة' => $project->description, 'المشكلة' => $project->problem, 'الحل' => $project->solution, 'النتائج' => $project->results] as $heading => $text)
                        @continue(blank(strip_tags((string) $text)))
                        <div>
                            <h2 class="text-2xl font-semibold text-brand-white">{{ $heading }}</h2>
                            <div class="rich mt-3 max-w-3xl leading-9 text-brand-muted">{{ rich_text($text) }}</div>
                        </div>
                    @endforeach
                </div>

                <aside class="card-tech h-fit">
                    <h2 class="text-xl font-semibold text-brand-white">معلومات المشروع</h2>
                    <dl class="mt-5 space-y-3 text-brand-muted">
                        @foreach ([
                            'التصنيف' => $project->category?->name,
                            'المدة' => $project->duration,
                            'الحالة' => $project->status_label,
                            'العميل' => $project->show_client_name ? $project->client_name : null,
                        ] as $term => $value)
                            @continue(blank($value))
                            <div class="flex justify-between gap-4"><dt>{{ $term }}</dt><dd class="text-brand-white">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                    @if ($project->technologies->isNotEmpty())
                        <ul class="mt-6 flex flex-wrap gap-2" dir="ltr">
                            @foreach ($project->technologies as $technology)
                                <li class="chip">{{ $technology->name }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @php
                        $links = collect([['رابط المشروع', $project->live_url], ['نسخة تجريبية', $project->demo_url]])
                            ->concat($project->links->map(fn ($link) => [$link->label, $link->url]))
                            ->filter(fn ($link) => filled($link[1]) && safe_url($link[1]) !== '#');
                    @endphp
                    @foreach ($links as [$label, $url])
                        <a href="{{ safe_url($url) }}" target="_blank" rel="noopener" class="btn-secondary mt-4 w-full">{{ $label }}</a>
                    @endforeach
                </aside>
            </div>

            @if ($project->images->count() > 1)
                <h2 class="mt-16 text-2xl font-semibold text-brand-white">صور من المشروع</h2>
                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    @foreach ($project->images as $image)
                        <a href="{{ asset('storage/'.$image->path) }}" target="_blank" class="block overflow-hidden rounded-2xl border border-brand-border">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text ?: $image->title ?: $project->name }}" loading="lazy" class="w-full">
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($project->features->isNotEmpty())
                <h2 class="mt-16 text-2xl font-semibold text-brand-white">المميزات</h2>
                <dl class="mt-6 grid gap-x-10 gap-y-6 md:grid-cols-2">
                    @foreach ($project->features as $feature)
                        <div class="border-t border-brand-border pt-4">
                            <dt class="text-lg font-semibold text-brand-glow">{{ $feature->title }}</dt>
                            <dd class="mt-1 leading-7 text-brand-muted">{{ $feature->description }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            @if ($relatedProjects->isNotEmpty())
                <h2 class="mt-16 text-2xl font-semibold text-brand-white">مشاريع ذات صلة</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedProjects as $relatedProject)
                        <x-project-card :project="$relatedProject" />
                    @endforeach
                </div>
            @endif

            <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand-card p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">هل تريد نظاماً مشابهاً؟</h2>
                    <p class="mt-2 leading-8 text-brand-muted">أرسل لنا طبيعة عملك ونقترح نسخة تناسبك.</p>
                </div>
                <x-button href="{{ route('request-project') }}" class="shrink-0">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
