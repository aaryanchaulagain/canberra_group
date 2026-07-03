<!DOCTYPE html>
<html lang="en-AU" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @hasSection('meta_title')
        @php
            $pageTitle = trim($__env->yieldContent('meta_title'));
            $pageDescription = trim($__env->yieldContent('meta_description'));
            $canonical = trim($__env->yieldContent('canonical')) ?: site_url('/');
            $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/cbr-home-loan/logo.svg');
        @endphp
    @else
        @php
            $pageTitle = site_config('seo.title').site_config('seo.title_suffix');
            $pageDescription = site_config('seo.description');
            $canonical = site_url('/');
            $ogImage = asset('images/cbr-home-loan/logo.svg');
        @endphp
    @endif

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cbr-home-loan/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="{{ site_config('theme_color') }}">

    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CBR Home Loan">

    @vite([site_asset('css'), site_asset('js')])
    @stack('styles')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="hl-site font-sans text-slate-800 bg-white antialiased" x-data="{ mobileOpen: false, servicesOpen: false, calcOpen: false }">
    <x-cbr-home-loan.site-header />

    <main>
        @yield('content')
    </main>

    <x-cbr-home-loan.site-footer />

    @stack('scripts')
</body>
</html>
