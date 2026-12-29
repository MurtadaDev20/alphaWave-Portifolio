@extends('layouts.app', ['pageName' => __('messages.pages.faqs')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.faqs')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.faqs')" :description="'إجابات مختصرة عن الخدمات والتكلفة ومدة التنفيذ والدعم.'" />

            <x-faq-list :faqs="$faqs" open-first class="mt-12 max-w-4xl" />
        </div>
    </section>
@endsection
