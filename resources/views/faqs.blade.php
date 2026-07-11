@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.faqs')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.faqs')"
                :description="'إجابات مختصرة عن الخدمات، التسعير، مدة التنفيذ، والدعم بعد الإطلاق.'"
            />
            <div class="mx-auto mt-12 max-w-4xl space-y-4">
                @foreach ($faqs as $faq)
                    <div class="card-tech" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                        <button type="button" class="flex w-full justify-between gap-4 text-right" x-on:click="open = ! open">
                            <span class="text-lg font-semibold text-white">{{ $faq->question }}</span>
                            <span class="text-brand-glow">+</span>
                        </button>
                        <p x-show="open" x-transition class="mt-4 leading-8 text-brand-muted">{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
