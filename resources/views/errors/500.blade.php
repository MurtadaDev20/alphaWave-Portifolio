@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-glow">500</p>
            <h1 class="mt-4 text-4xl font-bold text-white">{{ __('messages.messages.server_error') }}</h1>
            <p class="mt-5 leading-8 text-brand-muted">نعتذر عن الإزعاج. يرجى المحاولة لاحقاً أو التواصل معنا إذا استمرت المشكلة.</p>
            <x-button href="{{ route('home') }}" class="mt-8">{{ __('messages.buttons.back_home') }}</x-button>
        </div>
    </section>
@endsection
