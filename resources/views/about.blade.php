@extends('layouts.app', ['pageName' => __('messages.pages.about')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.about')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.about')" :description="$page?->content ?? null" />

            <div class="mt-12 grid gap-12 lg:grid-cols-2">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">{{ $aboutSection?->title ?? 'من نحن' }}</h2>
                    <div class="rich mt-4 leading-9 text-brand-muted">{{ rich_text(setting('general.about_long') ?: $aboutSection?->content) }}</div>
                </div>
                <dl class="grid content-start gap-8 sm:grid-cols-2">
                    @foreach (($whyUsSection?->settings['items'] ?? []) as $item)
                        <div>
                            <dt class="text-lg font-semibold text-brand-glow">{{ $item['title'] ?? '' }}</dt>
                            <dd class="mt-2 leading-7 text-brand-muted">{{ $item['description'] ?? '' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            @if ($teamMembers->isNotEmpty())
                <x-section-heading title="فريق العمل" class="mt-16" />
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($teamMembers as $member)
                        <article class="card-tech">
                            @if ($member->photo)
                                <img src="{{ asset('storage/'.$member->photo) }}" alt="{{ $member->name }}" loading="lazy" class="h-20 w-20 rounded-full object-cover">
                            @else
                                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-brand-primary/15 text-2xl font-bold text-brand-glow" aria-hidden="true">{{ mb_substr($member->name, 0, 1) }}</div>
                            @endif
                            <h3 class="mt-5 text-xl font-semibold text-brand-white">{{ $member->name }}</h3>
                            <p class="mt-1 text-brand-muted">{{ $member->job_title }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
            <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand-card p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">عندك مشروع ببالك؟</h2>
                    <p class="mt-2 leading-8 text-brand-muted">احكي لنا عنه ونرجع لك بخطة أولية.</p>
                </div>
                <x-button href="{{ route('request-project') }}" class="shrink-0">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
