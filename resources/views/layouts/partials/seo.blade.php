@php
    $brandName = __('messages.brand.name');
    $brandNameAr = 'ألفا ويف تك';
    $contactEmail = $contactPhone = $contactAddress = null;

    try {
        $brandName = setting('general.company_name_en', $brandName);
        $brandNameAr = setting('general.company_name_ar', $brandNameAr);
        $contactEmail = setting('contact.email', $contactEmail);
        $contactPhone = setting('contact.phone', $contactPhone);
        $contactAddress = setting('contact.address', $contactAddress);
    } catch (Throwable) {
        //
    }

    // Inner pages pass their heading, so each page gets its own title in search results.
    $pageName = $pageName ?? null;
    $seoDefaults = [
        'title' => $pageName ? $pageName.' | '.$brandName : setting('seo.seo_title', __('messages.seo.title')),
        'description' => setting('seo.seo_description', __('messages.seo.description')),
        'keywords' => setting('seo.seo_keywords', __('messages.seo.keywords')),
    ];

    $siteUrl = url('/');
    $canonical = $canonical ?? url()->current();
    $title = $title ?? $project->seo_title ?? $page->seo_title ?? $seoDefaults['title'];
    $description = $description ?? $project->seo_description ?? $page->seo_description ?? $seoDefaults['description'];
    $keywords = $keywords ?? $project->seo_keywords ?? $page->seo_keywords ?? $seoDefaults['keywords'];
    $image = $image ?? (isset($project) && $project->og_image ? asset('storage/'.$project->og_image) : null) ?? asset('images/og-cover.jpg');
    $jsonLdFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;

    if (isset($project) && method_exists($project, 'getFirstMediaUrl')) {
        $image = $project->og_image ? asset('storage/'.$project->og_image) : ($project->getFirstMediaUrl('og_image') ?: $project->cover_url ?: $image);
    }

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => $siteUrl.'/#organization',
        'name' => $brandName,
        'alternateName' => $brandNameAr,
        'url' => $siteUrl,
        'logo' => asset('images/logo-mark.png'),
        'email' => $contactEmail,
        'telephone' => $contactPhone,
        'address' => $contactAddress,
    ];
    $organizationSchema = array_filter($organizationSchema);

    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $siteUrl.'/#website',
        'name' => $brandName,
        'url' => $siteUrl,
        'inLanguage' => 'ar',
        'publisher' => ['@id' => $siteUrl.'/#organization'],
    ];

    $schemaBlocks = [$organizationSchema, $websiteSchema];

    if (! empty($breadcrumbs ?? [])) {
        $breadcrumbItems = collect($breadcrumbs)
            ->prepend(['label' => __('messages.pages.home'), 'url' => route('home')])
            ->values()
            ->map(fn (array $item, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
                'item' => $item['url'] ?? $canonical,
            ])
            ->all();

        $schemaBlocks[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];
    }

    if (isset($project)) {
        $schemaBlocks[] = [
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->name,
            'description' => $project->short_description ?: $description,
            'url' => $canonical,
            'image' => $image,
            'publisher' => ['@id' => $siteUrl.'/#organization'],
            'inLanguage' => 'ar',
        ];
    }
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="{{ isset($project) ? 'article' : 'website' }}">
<meta property="og:locale" content="ar_AR">
<meta property="og:site_name" content="{{ $brandName }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

@foreach ($schemaBlocks as $schema)
    <script type="application/ld+json">{!! json_encode($schema, $jsonLdFlags) !!}</script>
@endforeach
