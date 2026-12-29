<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>الموقع تحت الصيانة | ALPHA WAVE TECH</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <style>:root{--c-bg:4 18 12;--c-card:11 32 23;--c-primary:16 199 106;--c-accent:124 245 181}</style>
    @vite(['resources/css/app.css'])
</head>
<body>
    <main class="flex min-h-screen flex-col items-center justify-center px-6 text-center">
        <x-logo size="h-14" />
        <h1 class="mt-10 text-3xl font-bold">الموقع تحت الصيانة</h1>
        <p class="mt-4 max-w-md leading-8 text-brand-muted">{{ $message ?: 'نشتغل على تحديث الموقع ونرجع قريباً.' }}</p>
        @if (whatsapp_url())
            <a href="{{ whatsapp_url() }}" class="btn-primary mt-8">تواصل واتساب</a>
        @endif
    </main>
</body>
</html>
