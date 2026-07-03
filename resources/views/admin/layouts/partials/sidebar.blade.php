@php
    use App\Support\AdminSiteRegistry;

    $registry = app(AdminSiteRegistry::class);
    $moduleConfig = config('admin.modules', []);
    $contentModules = array_keys($moduleConfig);
@endphp

<aside class="admin-sidebar" :class="{ 'admin-sidebar--open': sidebarOpen }">
    <div class="flex h-16 shrink-0 items-center border-b border-white/10 px-6">
        <span class="font-semibold text-gold-400">Canberra Admin</span>
    </div>

    <nav class="admin-sidebar__nav" aria-label="{{ __('Admin navigation') }}">
        <div class="admin-sidebar__section">
            <p class="admin-sidebar__section-label">{{ __('Global') }}</p>
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="admin-sidebar__link {{ request()->routeIs('admin.dashboard') ? 'admin-sidebar__link--active' : '' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    {{ __('Dashboard') }}
                </a>
                <a href="{{ route('admin.sites.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.sites.*') ? 'admin-sidebar__link--active' : '' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                    {{ __('Sites') }}
                </a>
                <a href="{{ route('admin.leads.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.leads.*') ? 'admin-sidebar__link--active' : '' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ __('Leads') }}
                </a>
            </div>
        </div>

        <div class="admin-sidebar__section space-y-3">
            <p class="admin-sidebar__section-label">{{ __('Site Content') }}</p>

            @foreach ($registry->sites() as $site)
                <x-admin.site-sidebar-group
                    :site="$site"
                    :modules="$contentModules"
                    :module-config="$moduleConfig"
                />
            @endforeach
        </div>
    </nav>
</aside>
