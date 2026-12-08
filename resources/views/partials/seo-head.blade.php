@php
    /** @var \App\Support\SeoMeta|null $seo */
    $seo = $seo ?? null;
@endphp
@if ($seo)
    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
    <link rel="canonical" href="{{ $seo->canonical }}">
    @if ($seo->noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $seo->title }}">
    <meta property="og:description" content="{{ $seo->description }}">
    <meta property="og:url" content="{{ $seo->canonical }}">
    <meta property="og:type" content="{{ $seo->ogType }}">
    <meta property="og:image" content="{{ $seo->ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo->title }}">
    <meta name="twitter:description" content="{{ $seo->description }}">
    <meta name="twitter:image" content="{{ $seo->ogImage }}">
    @if (! empty($seo->jsonLdGraph))
        <script type="application/ld+json">@json(['@context' => 'https://schema.org', '@graph' => $seo->jsonLdGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    @endif
@else
    <title>@yield('title', config('app.name'))</title>
@endif