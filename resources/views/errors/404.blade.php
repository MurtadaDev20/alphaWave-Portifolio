@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-6xl font-bold text-brand-primary">404</p>
            <h1 class="mt-6 text-3xl font-bold text-brand-white">{{ __('messages.messages.not_found') }}</h1>
            <p class="mt-5 leading-8 text-brand-muted">قد يكون الرابط تغير أو تمت إزالة الصفحة المطلوبة.</p>
            <x-button href="{{ route('home') }}" class="mt-8">{{ __('messages.buttons.back_home') }}</x-button>
        </div>
    </section>
@endsection
