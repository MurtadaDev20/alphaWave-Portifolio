@extends('layouts.app', ['pageName' => __('messages.pages.process')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.process')]]" class="mb-8" />
            <x-section-heading level="h1" :title="$section?->title ?? __('messages.pages.process')" :description="$section?->content ?? 'من التحليل والتصميم إلى التطوير والإطلاق والدعم.'" />

            <x-steps :steps="$section?->settings['steps'] ?? ['اكتشاف', 'تصميم', 'تطوير', 'إطلاق']" class="mt-12" />
            <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand-card p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">نبدأ بالخطوة الأولى؟</h2>
                    <p class="mt-2 leading-8 text-brand-muted">أرسل فكرتك ونرجع لك بنطاق العمل والمدة.</p>
                </div>
                <x-button href="{{ route('request-project') }}" class="shrink-0">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
