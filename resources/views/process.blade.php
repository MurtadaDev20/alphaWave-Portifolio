@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.process')]]" class="mb-8" />
            <x-section-heading
                :title="$section?->title ?? __('messages.pages.process')"
                :description="$section?->content ?? 'من الاكتشاف والتحليل إلى التصميم، التطوير، الإطلاق، والتحسين المستمر.'"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach (($section?->settings['steps'] ?? ['اكتشاف', 'تصميم', 'تطوير', 'إطلاق']) as $step)
                    <div class="card-tech text-center">
                        <span class="text-lg font-semibold text-brand-glow">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="mt-3 text-xl font-semibold text-white">{{ $step }}</h2>
                        <p class="mt-3 leading-7 text-brand-muted">مرحلة واضحة قابلة للمراجعة لضمان تقدم المشروع بثبات.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
