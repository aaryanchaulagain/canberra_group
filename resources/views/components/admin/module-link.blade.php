@props([
    'siteSlug',
    'module',
    'label',
    'icon',
])

@php
    $isActive = ($adminSiteSlug ?? null) === $siteSlug && ($adminModule ?? null) === $module;
@endphp

<a
    href="{{ admin_route($module, 'index', [], $siteSlug) }}"
    class="admin-sidebar__link admin-sidebar__module-link {{ $isActive ? 'admin-sidebar__link--active' : '' }}"
>
    <svg class="h-4 w-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/>
    </svg>
    <span>{{ $label }}</span>
</a>
