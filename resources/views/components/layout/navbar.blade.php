@php
    use App\Enums\SiteKey;
    $site = current_site();
    $isMain = $site === SiteKey::MainSite;
    $prefix = $site->value;
    $routeActive = fn (string $name) => request()->routeIs($prefix.'.'.$name) ? 'site-navbar__link--active' : '';
@endphp

<header class="site-navbar" role="banner" x-data="siteNavbar">
    <nav class="container-site" aria-label="{{ __('Primary navigation') }}">
        <div class="flex items-center justify-between py-4">
            <a href="{{ site_route('home') }}" class="site-navbar__brand">
                @if (is_file(public_path(site_config('logo'))))
                    <img src="{{ site_logo_url() }}" alt="{{ site_config('name') }}" class="h-9 w-auto" width="140" height="36" decoding="async">
                @else
                    {{ site_config('name') }}
                @endif
            </a>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg p-2 text-navy-900 lg:hidden"
                @click="toggle()"
                :aria-expanded="open"
                aria-controls="primary-menu"
            >
                <span class="sr-only">{{ __('Open menu') }}</span>
                <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div
                id="primary-menu"
                class="absolute left-0 right-0 top-full hidden border-b border-surface-200 bg-white px-4 py-4 shadow-lg lg:static lg:flex lg:items-center lg:gap-8 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                :class="{ 'max-lg:block': open }"
                @click.outside="open = false"
            >
                <ul class="flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-6">
                    <li><a href="{{ site_route('home') }}" class="site-navbar__link block py-2 {{ $routeActive('home') }}">{{ __('Home') }}</a></li>

                    @if ($isMain)
                        @foreach (subsites() as $subsiteKey => $subsite)
                            <li>
                                <a href="{{ site_url($subsiteKey) }}" class="site-navbar__link block py-2">
                                    {{ $subsite['name'] }}
                                </a>
                            </li>
                        @endforeach
                        <li><a href="{{ site_route('contact') }}" class="site-navbar__link block py-2 {{ $routeActive('contact') }}">{{ __('Contact') }}</a></li>
                    @else
                        <li><a href="{{ site_route('about') }}" class="site-navbar__link block py-2 {{ $routeActive('about') }}">{{ __('About') }}</a></li>
                        <li><a href="{{ site_route('services') }}" class="site-navbar__link block py-2 {{ $routeActive('services') }}">{{ __('Services') }}</a></li>
                        @if ($site === SiteKey::CbrAdvisory)
                            <li><a href="{{ site_route('team') }}" class="site-navbar__link block py-2 {{ $routeActive('team') }}">{{ __('Team') }}</a></li>
                            <li><a href="{{ site_route('resources') }}" class="site-navbar__link block py-2 {{ $routeActive('resources') }}">{{ __('Resources') }}</a></li>
                        @endif
                        <li><a href="{{ site_route('contact') }}" class="site-navbar__link block py-2 {{ $routeActive('contact') }}">{{ __('Contact') }}</a></li>
                        <li class="border-t border-surface-200 pt-2 lg:border-0 lg:pt-0">
                            <a href="{{ site_url('main-site') }}" class="site-navbar__link block py-2 text-gold-600">{{ __('Back to Group') }}</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</header>
