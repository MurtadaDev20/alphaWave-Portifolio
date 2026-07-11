<?php

return [
    'company' => [
        'name' => env('ALPHAWAVE_COMPANY_NAME', 'ALPHAWAVE TECH'),
        'email' => env('ALPHAWAVE_COMPANY_EMAIL', 'info@alphawave.tech'),
        'phone' => env('ALPHAWAVE_COMPANY_PHONE', ''),
        'whatsapp' => env('ALPHAWAVE_COMPANY_WHATSAPP', ''),
        'address' => env('ALPHAWAVE_COMPANY_ADDRESS', ''),
    ],

    'brand' => [
        'primary_color' => env('ALPHAWAVE_PRIMARY_COLOR', '#2563eb'),
        'secondary_color' => env('ALPHAWAVE_SECONDARY_COLOR', '#0f172a'),
        'accent_color' => env('ALPHAWAVE_ACCENT_COLOR', '#38bdf8'),
        'text_color' => env('ALPHAWAVE_TEXT_COLOR', '#111827'),
        'muted_color' => env('ALPHAWAVE_MUTED_COLOR', '#64748b'),
        'background_color' => env('ALPHAWAVE_BACKGROUND_COLOR', '#ffffff'),
    ],

    'seo' => [
        'title' => env('ALPHAWAVE_SEO_TITLE', 'ALPHAWAVE TECH'),
        'description' => env('ALPHAWAVE_SEO_DESCRIPTION', 'Digital solutions, web systems, and software services.'),
        'keywords' => env('ALPHAWAVE_SEO_KEYWORDS', 'software, web development, systems, hosting'),
    ],
];
