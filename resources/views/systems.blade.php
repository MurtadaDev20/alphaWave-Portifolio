@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.systems')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.systems')"
                :description="'حلول وأنظمة داخلية لإدارة العمليات، الطلبات، العملاء، والتقارير.'"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($systems as $system)
                    <article class="card-tech">
                        <div class="flex items-center justify-between gap-4">
                            <x-tech-icon :name="$system->icon ?? 'squares-2x2'" class="h-6 w-6" />
                            @if ($system->is_featured)
                                <span class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs text-brand-glow">مميز</span>
                            @endif
                        </div>
                        <h2 class="mt-4 text-xl font-semibold text-white">{{ $system->name }}</h2>
                        <p class="mt-4 leading-8 text-brand-muted">{{ $system->short_description }}</p>
                        <ul class="mt-5 space-y-2 text-sm text-brand-muted">
                            @foreach (($system->features ?? []) as $feature)
                                <li>• {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
            <div class="card-tech mt-12 text-center">
                <h2 class="text-2xl font-semibold text-white">تحتاج نظاماً مشابهاً؟</h2>
                <p class="mx-auto mt-3 max-w-2xl leading-8 text-brand-muted">أرسل لنا طبيعة العمل وسنقترح نسخة مناسبة من النظام مع مراحل تنفيذ واضحة.</p>
                <x-button href="{{ route('request-project') }}" class="mt-6">اطلب نظامك</x-button>
            </div>
        </div>
    </section>
@endsection
