<header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-surface-200 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-4 min-w-0">
        <button type="button" class="rounded-lg p-2 text-navy-900 lg:hidden" @click="toggleSidebar()">
            <span class="sr-only">{{ __('Open sidebar') }}</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <p class="truncate text-sm font-medium text-slate-600 lg:hidden">
            @yield('page_title', 'Dashboard')
        </p>
    </div>

    <div class="flex items-center gap-4 shrink-0">
        <span class="hidden text-sm text-slate-500 sm:inline">{{ auth()->user()?->name }}</span>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">{{ __('Logout') }}</button>
        </form>
    </div>
</header>
