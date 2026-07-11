@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.services')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.services')"
                :description="'تصميم وتطوير مواقع، متاجر، تطبيقات ويب، وتجارب رقمية مخصصة للشركات.'"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ($services as $service)
                    <article class="card-tech">
                        <x-tech-icon :name="$service->icon ?? 'cpu-chip'" class="h-7 w-7" />
                        <h2 class="mt-3 text-xl font-semibold text-white">{{ $service->name }}</h2>
                        <p class="mt-4 leading-7 text-brand-muted">{{ $service->description }}</p>
                        <ul class="mt-5 space-y-2 text-sm text-brand-muted">
                            @foreach (($service->features ?? []) as $feature)
                                <li>• {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
