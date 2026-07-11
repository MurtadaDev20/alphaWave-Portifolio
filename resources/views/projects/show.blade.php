@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[
                ['label' => __('messages.pages.projects'), 'url' => route('projects.index')],
                ['label' => $project->name],
            ]" class="mb-8" />
            <x-section-heading
                :title="$project->name"
                :description="$project->short_description"
            />

            <div class="mt-12 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <article class="card-tech">
                    <div class="mb-8 flex h-72 items-center justify-center rounded-3xl bg-[radial-gradient(circle_at_top,rgba(85,200,120,0.25),transparent_60%),#07150E] p-8 text-center">
                        <span class="text-3xl font-bold text-brand-glow">{{ $project->name }}</span>
                    </div>
                    <h2 class="text-2xl font-semibold text-white">نظرة عامة</h2>
                    <p class="mt-4 leading-9 text-brand-muted">{{ $project->description }}</p>
                    <div class="mt-8 grid gap-5 md:grid-cols-2">
                        <div class="rounded-2xl border border-brand-border bg-white/5 p-5">
                            <h3 class="font-semibold text-brand-glow">المشكلة</h3>
                            <p class="mt-3 leading-8 text-brand-muted">{{ $project->problem }}</p>
                        </div>
                        <div class="rounded-2xl border border-brand-border bg-white/5 p-5">
                            <h3 class="font-semibold text-brand-glow">الحل</h3>
                            <p class="mt-3 leading-8 text-brand-muted">{{ $project->solution }}</p>
                        </div>
                    </div>
                </article>

                <aside class="space-y-6">
                    <div class="card-tech">
                        <h2 class="text-xl font-semibold text-white">معلومات المشروع</h2>
                        <dl class="mt-5 space-y-3 text-sm text-brand-muted">
                            <div class="flex justify-between gap-4"><dt>التصنيف</dt><dd class="text-white">{{ $project->category?->name ?? 'عام' }}</dd></div>
                            <div class="flex justify-between gap-4"><dt>المدة</dt><dd class="text-white">{{ $project->duration }}</dd></div>
                            <div class="flex justify-between gap-4"><dt>الحالة</dt><dd class="text-white">{{ $project->status }}</dd></div>
                        </dl>
                    </div>
                    <div class="card-tech">
                        <h2 class="text-xl font-semibold text-white">التقنيات</h2>
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($project->technologies as $technology)
                                <span class="rounded-full border border-brand-border px-3 py-1 text-xs text-brand-muted">{{ $technology->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($project->features as $feature)
                    <article class="card-tech">
                        <h2 class="text-lg font-semibold text-white">{{ $feature->title }}</h2>
                        <p class="mt-3 leading-7 text-brand-muted">{{ $feature->description }}</p>
                    </article>
                @endforeach
            </div>

            @if ($relatedProjects->isNotEmpty())
                <div class="mt-16">
                    <x-section-heading title="مشاريع ذات صلة" description="نماذج أخرى من نفس التصنيف." />
                    <div class="mt-8 grid gap-5 md:grid-cols-3">
                        @foreach ($relatedProjects as $relatedProject)
                            <a href="{{ route('projects.show', $relatedProject) }}" class="card-tech block">
                                <h2 class="text-lg font-semibold text-white">{{ $relatedProject->name }}</h2>
                                <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $relatedProject->short_description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="card-tech mt-12 text-center">
                <h2 class="text-2xl font-semibold text-white">هل تريد نظاماً مشابهاً؟</h2>
                <x-button href="{{ route('request-project') }}" class="mt-6">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
