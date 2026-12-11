{{--
    Metadatos SEO compartidos.
    Variables: $seo = [title, description, canonical, type?, image?, image_alt?, robots?, alternates? (locale => url), locale?, published?, modified?]
--}}
@php
    $seo = array_merge([
        'type' => 'website',
        'image' => asset(is_file(public_path('og-krealab.png')) ? 'og-krealab.png' : 'logo.png'),
        'image_alt' => 'Krealab — Laboratorio creativo digital',
        'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        'alternates' => [],
        'locale' => app()->getLocale(),
    ], $seo);
    $ogLocale = ['es' => 'es_VE', 'en' => 'en_US', 'pt' => 'pt_BR'][$seo['locale']] ?? 'es_VE';
@endphp
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    @foreach ($seo['alternates'] as $l => $href)
        <link rel="alternate" hreflang="{{ $l }}" href="{{ $href }}">
    @endforeach
    @if ($seo['alternates'])
        <link rel="alternate" hreflang="x-default" href="{{ reset($seo['alternates']) }}">
    @endif
    <meta name="theme-color" content="#071426">
    <meta name="author" content="Krealab">

    <meta property="og:site_name" content="Krealab">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta property="og:image:alt" content="{{ $seo['image_alt'] }}">
    @isset($seo['published'])
        <meta property="article:published_time" content="{{ $seo['published'] }}">
        <meta property="article:modified_time" content="{{ $seo['modified'] }}">
    @endisset
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['image'] }}">

    <link rel="alternate" type="application/rss+xml" title="Blog de Krealab" href="{{ route('blog.feed') }}">
