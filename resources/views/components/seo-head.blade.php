@props([
    'seo' => null,
    'title' => null,
])

@php
    $seoService = app(\App\Services\SeoService::class);
    $meta = is_array($seo)
        ? $seo
        : $seoService->make([
            'title' => $title ?: config('seo.default_title'),
            'canonical' => request()->getPathInfo() ?: '/',
        ]);

    $gscToken = trim((string) config('seo.google_site_verification', ''));
    $llmsUrl = $seoService->canonicalUrl('/llms.txt');
@endphp

<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
@if (! empty($meta['keywords']))
    <meta name="keywords" content="{{ $meta['keywords'] }}">
@endif
<meta name="robots" content="{{ $meta['robots'] }}">
<meta name="author" content="{{ config('seo.site_name') }}">
<meta name="geo.region" content="ID-JB">
<meta name="geo.placename" content="Bandung, Jawa Barat">

@if ($gscToken !== '')
    <meta name="google-site-verification" content="{{ $gscToken }}">
@endif

<link rel="canonical" href="{{ $meta['canonical'] }}">
<link rel="alternate" type="text/plain" title="LLMs Index" href="{{ $llmsUrl }}">

<!-- Open Graph / Social Sharing -->
<meta property="og:locale" content="{{ config('seo.locale', 'id_ID') }}">
<meta property="og:type" content="{{ $meta['og_type'] }}">
<meta property="og:site_name" content="{{ config('seo.site_name') }}">
<meta property="og:title" content="{{ $meta['title'] }}">
<meta property="og:description" content="{{ $meta['description'] }}">
<meta property="og:url" content="{{ $meta['canonical'] }}">
<meta property="og:image" content="{{ $meta['image'] }}">
<meta property="og:image:alt" content="{{ $meta['image_alt'] }}">

@if ($meta['og_type'] === 'article')
    @if (! empty($meta['published_time']))
        <meta property="article:published_time" content="{{ $meta['published_time'] }}">
    @endif
    @if (! empty($meta['modified_time']))
        <meta property="article:modified_time" content="{{ $meta['modified_time'] }}">
    @endif
    @if (! empty($meta['section']))
        <meta property="article:section" content="{{ $meta['section'] }}">
    @endif
    @foreach ($meta['tags'] ?? [] as $tag)
        <meta property="article:tag" content="{{ $tag }}">
    @endforeach
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $meta['title'] }}">
<meta name="twitter:description" content="{{ $meta['description'] }}">
<meta name="twitter:image" content="{{ $meta['image'] }}">
<meta name="twitter:image:alt" content="{{ $meta['image_alt'] }}">

<!-- Structured Data (JSON-LD untuk SEO, GEO & AEO) -->
@foreach ($meta['schemas'] ?? [] as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
