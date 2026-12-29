@extends('layouts.app', ['pageName' => __('messages.pages.services')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.services')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.services')" :description="'مواقع ومتاجر وأنظمة ولوحات تحكم، مع الاستضافة والدعم بعد التسليم.'" />

            <ul class="mt-14 grid gap-x-16 md:grid-cols-2">
                @foreach ($services as $service)
                    <li class="border-t border-brand-border py-7" data-reveal>
                        <h2 class="text-xl font-semibold text-brand-white">{{ $service->name }}</h2>
                        <p class="mt-2 leading-8 text-brand-muted">{{ $service->short_description }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand-card p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-brand-white">ما لقيت الخدمة اللي تحتاجها؟</h2>
                    <p class="mt-2 leading-8 text-brand-muted">اكتب لنا شنو تحتاج ونرد عليك بالحل المناسب.</p>
                </div>
                <x-button href="{{ route('request-project') }}" class="shrink-0">اطلب مشروعك</x-button>
            </div>
        </div>
    </section>
@endsection
