<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @hasSection('seo')
        @yield('seo')
    @else
        @include('layouts.partials.seo')
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <meta name="theme-color" content="{{ setting('appearance.secondary_color', '#04120C') }}">

    <link rel="preload" href="{{ asset('fonts/montserrat-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/ibm-plex-sans-arabic-arabic-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <style>
        {{-- Part of the page, so the first paint does not wait for one more file. --}}
        {!! str_replace('url(', 'url(/fonts/', file_get_contents(public_path('fonts/fonts.css'))) !!}
        :root {
            --c-bg: {{ theme_color('appearance.secondary_color', '#04120C') }};
            --c-card: {{ theme_color('appearance.card_color', '#0B2017') }};
            --c-primary: {{ theme_color('appearance.primary_color', '#10C76A') }};
            --c-accent: {{ theme_color('appearance.accent_color', '#7CF5B5') }};
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:right-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-brand-primary focus:px-4 focus:py-2 focus:text-brand-dark">تخطي إلى المحتوى</a>

    @include('layouts.partials.header')

    <main id="main-content" class="overflow-x-clip">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <x-whatsapp-float :url="whatsapp_url()" />
    <x-back-to-top />

    @livewireScripts
    @stack('scripts')
</body>
</html>
