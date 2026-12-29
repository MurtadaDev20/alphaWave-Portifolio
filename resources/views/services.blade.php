@extends('layouts.app', ['pageName' => __('messages.pages.services')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.services')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.services')" :description="'مواقع ومتاجر وأنظمة ولوحات تحكم، مع الاستضافة والدعم بعد التسليم.'" />

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article class="card-tech">
                        <x-tech-icon :name="$service->icon ?? 'cpu-chip'" class="h-8 w-8" />
                        <h2 class="mt-4 text-xl font-semibold text-brand-white">{{ $service->name }}</h2>
                        <p class="mt-3 leading-7 text-brand-muted">{{ $service->short_description }}</p>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach (($service->features ?? []) as $feature)
                                <li class="chip">{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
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
