@extends('layouts.app', ['pageName' => __('messages.pages.systems')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.systems')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.systems')" :description="'أنظمة لإدارة العمليات والطلبات والعملاء والتقارير، نخصصها حسب شغلك.'" />

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($systems as $system)
                    <article class="card-tech">
                        <x-tech-icon :name="$system->icon ?? 'squares-2x2'" class="h-8 w-8" />
                        <h2 class="mt-4 text-xl font-semibold text-brand-white">{{ $system->name }}</h2>
                        <p class="mt-3 leading-7 text-brand-muted">{{ $system->short_description }}</p>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach (($system->features ?? []) as $feature)
                                <li class="chip">{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
            <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand-card p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">تحتاج نظاماً مشابهاً؟</h2>
                    <p class="mt-2 leading-8 text-brand-muted">أرسل لنا طبيعة عملك ونقترح نسخة مناسبة مع مراحل تنفيذ واضحة.</p>
                </div>
                <x-button href="{{ route('request-project') }}" class="shrink-0">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
