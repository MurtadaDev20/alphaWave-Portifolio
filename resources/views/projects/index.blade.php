@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.projects')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.projects')"
                :description="'استعرض مشاريع ALPHAWAVE TECH حسب التصنيف أو التقنية أو الحالة، وتعرف على المشكلة والحل في كل دراسة حالة.'"
            />
            <div class="mt-12">
                <livewire:project-list />
            </div>
        </div>
    </section>
@endsection
