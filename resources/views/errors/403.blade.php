@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-6xl font-bold text-brand-primary">403</p>
            <h1 class="mt-6 text-3xl font-bold text-brand-white">{{ __('messages.messages.forbidden') }}</h1>
            <p class="mt-5 leading-8 text-brand-muted">لا يمكن عرض هذه الصفحة باستخدام صلاحياتك الحالية.</p>
            <x-button href="{{ route('home') }}" class="mt-8">{{ __('messages.buttons.back_home') }}</x-button>
        </div>
    </section>
@endsection
