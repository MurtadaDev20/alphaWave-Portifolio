@extends('layouts.app', ['pageName' => __('messages.pages.projects')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.projects')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.projects')" :description="'استعرض المشاريع حسب التصنيف أو التقنية، وشوف المشكلة والحل بكل واحد.'" />

            <div class="mt-10"><livewire:project-list /></div>
        </div>
    </section>
@endsection
