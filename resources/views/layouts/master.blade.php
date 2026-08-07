<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seo = app(\App\Support\SeoMetaService::class)->resolve(
            request(),
            pageTitle: trim($__env->yieldContent('title')),
            metaTitle: trim($__env->yieldContent('meta_title')),
            metaDescription: trim($__env->yieldContent('meta_description')),
            canonical: trim($__env->yieldContent('canonical')),
            ogImage: trim($__env->yieldContent('og_image')),
            ogType: trim($__env->yieldContent('og_type')),
            robots: trim($__env->yieldContent('robots')),
            article: $article ?? null,
            page: $page ?? null,
        );
    @endphp

    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ site_config('seo.keywords') }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <meta name="theme-color" content="{{ site_config('theme_color') }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">

    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:image" content="{{ $seo['og_image'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:type" content="{{ $seo['og_type'] }}">
    <meta property="og:site_name" content="{{ site_config('name') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['og_image'] }}">

    @stack('meta')
    @yield('structured_data')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite([site_asset('css'), site_asset('js')])
    @stack('styles')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="site-{{ current_site()->value }} flex min-h-screen flex-col bg-white text-navy-900 antialiased" style="--site-theme: {{ site_config('theme_color') }}">
    <x-layout.navbar />

    <main id="main-content" class="flex-1" role="main">
        @yield('content')
    </main>

    <x-layout.footer />

    @stack('scripts')
</body>
</html>
