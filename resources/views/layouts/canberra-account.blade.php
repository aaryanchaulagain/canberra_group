<!DOCTYPE html>
<html lang="en-AU" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $brandLogo = is_file(public_path('images/canberra-account/logo.png'))
            ? asset('images/canberra-account/logo.png')
            : asset('images/canberra-account/logo.svg');
    @endphp

    @hasSection('meta_title')
        @php
            $pageTitle = trim($__env->yieldContent('meta_title'));
            $pageDescription = trim($__env->yieldContent('meta_description'));
            $canonical = trim($__env->yieldContent('canonical')) ?: site_url('/');
            $ogImage = trim($__env->yieldContent('og_image')) ?: $brandLogo;
        @endphp
    @else
        @php
            $pageTitle = 'Accounting & Taxation Experts | Canberra Accountants';
            $pageDescription = 'Canberra Accountants delivers premium accounting, taxation, SMSF, and business advisory services across Canberra, Sydney, Hobart, Adelaide and Australia-wide.';
            $canonical = site_url('/');
            $ogImage = $brandLogo;
        @endphp
    @endif

    <link rel="icon" type="image/png" sizes="32x32" href="{{ $brandLogo }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ $brandLogo }}">
    <link rel="apple-touch-icon" href="{{ $brandLogo }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Canberra Accountants">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @vite([site_asset('css'), site_asset('js')])
    @stack('styles')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans text-slate-800 bg-white antialiased" x-data="{ mobileOpen: false, servicesOpen: false, mobileServicesOpen: false }">
    <x-canberra-account.site-header />

    <main>
        @yield('content')
    </main>

    <x-canberra-account.site-footer />

    @stack('scripts')
</body>
</html>
