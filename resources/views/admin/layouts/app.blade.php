<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin/style.css', 'resources/js/admin/admin.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-surface-50 font-sans text-navy-900 antialiased" x-data="adminLayout">
    <div class="lg:flex min-h-screen">
        @include('admin.layouts.partials.sidebar')

        <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
            @include('admin.layouts.partials.topbar')

            <main class="flex-1 p-4 sm:p-6">
                <x-admin.flash />
                @yield('content')
            </main>
        </div>
    </div>

    <div
        x-show="sidebarOpen"
        x-cloak
        class="fixed inset-0 z-30 bg-navy-900/50 lg:hidden"
        @click="sidebarOpen = false"
    ></div>
</body>
</html>
