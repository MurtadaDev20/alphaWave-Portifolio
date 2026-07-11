@php
    $defaults = [
        'bg' => '#020D08',
        'primary' => '#55C878',
        'glow' => '#77E39A',
        'white' => '#FFFFFF',
        'muted' => '#D7DDD9',
        'card' => '#07150E',
        'border' => 'rgba(85, 200, 120, 0.20)',
        'whatsapp' => 'https://wa.me/966500000000',
    ];

    $theme = $defaults;

    if (function_exists('setting')) {
        try {
            $theme['bg'] = setting('theme.bg', $defaults['bg']) ?: $defaults['bg'];
            $theme['primary'] = setting('theme.primary', $defaults['primary']) ?: $defaults['primary'];
            $theme['glow'] = setting('theme.glow', $defaults['glow']) ?: $defaults['glow'];
            $theme['white'] = setting('theme.white', $defaults['white']) ?: $defaults['white'];
            $theme['muted'] = setting('theme.muted', $defaults['muted']) ?: $defaults['muted'];
            $theme['card'] = setting('theme.card', $defaults['card']) ?: $defaults['card'];
            $theme['border'] = setting('theme.border', $defaults['border']) ?: $defaults['border'];
            $theme['whatsapp'] = setting('contact.whatsapp_url', $defaults['whatsapp']) ?: $defaults['whatsapp'];
        } catch (Throwable) {
            $theme = $defaults;
        }
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @hasSection('seo')
        @yield('seo')
    @else
        @include('layouts.partials.seo')
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-bg: {{ $theme['bg'] }};
            --brand-primary: {{ $theme['primary'] }};
            --brand-glow: {{ $theme['glow'] }};
            --brand-white: {{ $theme['white'] }};
            --brand-muted: {{ $theme['muted'] }};
            --brand-card: {{ $theme['card'] }};
            --brand-border: {{ $theme['border'] }};
        }
    </style>

    @vite(['resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased selection:bg-brand-primary/30">
    <div class="relative min-h-screen overflow-hidden">
        <x-network-bg />

        @include('layouts.partials.header')

        <main id="main-content" class="relative z-10">
            @yield('content')
        </main>

        @include('layouts.partials.footer')

        <x-whatsapp-float :url="$theme['whatsapp']" />
        <x-back-to-top />
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
