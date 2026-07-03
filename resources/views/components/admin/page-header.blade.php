@props([
    'title' => null,
    'module' => null,
])

@php
    $pageTitle = $title ?? (isset($adminSiteName, $adminModuleLabel)
        ? "{$adminSiteName} / {$adminModuleLabel}"
        : ($adminModuleLabel ?? 'Dashboard'));

    $breadcrumbs = [
        __('Dashboard') => route('admin.dashboard'),
    ];

    if (isset($adminSiteName, $adminSiteSlug, $adminModule, $adminModuleLabel)) {
        $breadcrumbs[$adminSiteName] = admin_route($adminModule, 'index', [], $adminSiteSlug);
        $breadcrumbs[$adminModuleLabel] = null;
    }
@endphp

<div class="mb-6 space-y-3">
    <x-admin.breadcrumbs :items="$breadcrumbs" />

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-xl font-semibold text-navy-900">{{ $pageTitle }}</h1>

        @if ($module ?? $adminModule ?? null)
            <x-admin.site-switcher :module="$module ?? $adminModule" />
        @endif
    </div>
</div>
