@extends('layouts.app', ['pageName' => __('messages.pages.systems')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.systems')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.systems')" :description="'أنظمة لإدارة العمليات والطلبات والعملاء والتقارير، نخصصها حسب شغلك.'" />

            <ul class="mt-14 grid gap-x-16 md:grid-cols-2">
                @foreach ($systems as $system)
                    <li class="border-t border-brand-border py-7" data-reveal>
                        <h2 class="text-xl font-semibold text-brand-white">{{ $system->name }}</h2>
                        <p class="mt-2 leading-8 text-brand-muted">{{ $system->short_description }}</p>
                    </li>
                @endforeach
            </ul>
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
