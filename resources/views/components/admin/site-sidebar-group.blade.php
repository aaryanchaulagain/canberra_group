@props([
    'site',
    'modules' => [],
    'moduleConfig' => [],
])

@php
    $isActiveSite = ($adminSiteSlug ?? null) === $site['slug'];
    $hasActiveModule = $isActiveSite && ($adminModule ?? null);
@endphp

<div class="admin-sidebar__site-group" x-data="{ open: {{ $isActiveSite ? 'true' : 'false' }} }">
    <button
        type="button"
        class="admin-sidebar__site-toggle {{ $isActiveSite ? 'admin-sidebar__site-toggle--active' : '' }}"
        @click="open = !open"
        :aria-expanded="open"
    >
        <span class="truncate">{{ $site['name'] }}</span>
        <svg class="h-4 w-4 shrink-0 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-collapse class="mt-1 space-y-0.5 pl-1">
        @foreach ($modules as $module)
            @if (in_array($module, $site['modules'], true))
                <x-admin.module-link
                    :site-slug="$site['slug']"
                    :module="$module"
                    :label="app(\App\Support\AdminSiteRegistry::class)->moduleLabel($module, $site['site_key'])"
                    :icon="$moduleConfig[$module]['icon'] ?? ''"
                />
            @endif
        @endforeach
    </div>
</div>
