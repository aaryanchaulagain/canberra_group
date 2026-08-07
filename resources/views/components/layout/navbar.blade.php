@php
    use App\Enums\SiteKey;
    $site = current_site();
    $isMain = $site === SiteKey::MainSite;
    $isAssetFinance = $site === SiteKey::CbrAdvisory;
    $prefix = $site->value;
    $routeActive = function (string $name) use ($prefix): string {
        $patterns = [$prefix.'.'.$name, $prefix.'.path.'.$name];

        if ($name === 'resources') {
            $patterns[] = $prefix.'.resources*';
            $patterns[] = $prefix.'.path.resources*';
        }

        if ($name === 'services') {
            $patterns[] = $prefix.'.services*';
            $patterns[] = $prefix.'.path.services*';
        }

        return request()->routeIs(...$patterns) ? 'site-navbar__link--active' : '';
    };
    $serviceGroups = $isAssetFinance ? config('cbr-asset-finance.nav_service_groups', []) : [];
    $flatServices = collect($serviceGroups)->flatMap(fn ($group) => $group['items'] ?? []);
@endphp

<header class="site-navbar" role="banner" x-data="siteNavbar" @keydown.escape.window="closeAll()">
    <nav class="container-site" aria-label="{{ __('Primary navigation') }}">
        <div class="relative flex items-center justify-between gap-3 py-3 sm:py-4">
            <a href="{{ site_route('home') }}" class="site-navbar__brand min-w-0 shrink" @click="closeAll()">
                @if (is_file(public_path(site_config('logo'))))
                    <img src="{{ site_logo_url() }}" alt="{{ site_config('name') }}" class="h-8 w-auto sm:h-9" width="168" height="36" decoding="async">
                @else
                    <span class="truncate">{{ site_config('name') }}</span>
                @endif
            </a>

            <div class="flex items-center gap-2 lg:hidden">
                @if ($isAssetFinance)
                    <a href="{{ site_route('quote') }}" class="btn btn-primary !px-3 !py-2 text-xs sm:!px-4 sm:text-sm" @click="closeAll()">
                        {{ __('Quote') }}
                    </a>
                @endif
                <button
                    type="button"
                    class="site-navbar__menu-btn inline-flex h-11 w-11 items-center justify-center rounded-xl border border-surface-200 bg-white text-navy-900 shadow-sm"
                    @click="toggle()"
                    :aria-expanded="open.toString()"
                    aria-controls="primary-menu"
                >
                    <span class="sr-only" x-text="open ? '{{ __('Close menu') }}' : '{{ __('Open menu') }}'"></span>
                    <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Mobile backdrop --}}
            <div
                x-cloak
                x-show="open"
                x-transition.opacity.duration.200ms
                class="fixed inset-0 top-[var(--nav-offset,4.25rem)] z-40 bg-navy-950/45 backdrop-blur-[2px] lg:hidden"
                @click="closeAll()"
                aria-hidden="true"
            ></div>

            <div
                id="primary-menu"
                class="site-navbar__panel absolute left-0 right-0 top-full z-50 hidden max-h-[min(calc(100dvh-4.5rem),42rem)] overflow-y-auto overscroll-contain border-b border-surface-200 bg-white px-4 py-3 shadow-xl lg:static lg:z-auto lg:flex lg:max-h-none lg:items-center lg:gap-6 lg:overflow-visible lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                :class="{ 'max-lg:block': open }"
                @click.outside="if (isDesktop) closeAll()"
            >
                <ul class="flex flex-col gap-0.5 lg:flex-row lg:items-center lg:gap-5">
                    <li>
                        <a href="{{ site_route('home') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('home') }}" @click="closeAll()">{{ __('Home') }}</a>
                    </li>

                    @if ($isMain)
                        @foreach (subsites() as $subsiteKey => $subsite)
                            <li>
                                <a href="{{ site_url($subsiteKey) }}" class="site-navbar__link site-navbar__touch-link" @click="closeAll()">
                                    {{ $subsite['name'] }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ site_route('contact') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('contact') }}" @click="closeAll()">{{ __('Contact') }}</a>
                        </li>
                    @else
                        <li>
                            <a href="{{ site_route('about') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('about') }}" @click="closeAll()">{{ __('About Us') }}</a>
                        </li>

                        @if ($isAssetFinance)
                            <li
                                class="relative"
                                @mouseenter="openServices()"
                                @mouseleave="closeServices()"
                            >
                                {{-- Mobile: full-width accordion trigger --}}
                                <div class="flex items-stretch gap-1 lg:hidden">
                                    <button
                                        type="button"
                                        class="site-navbar__link site-navbar__touch-link flex flex-1 items-center justify-between gap-3 text-left {{ $routeActive('services') }}"
                                        @click.stop="toggleServices()"
                                        :aria-expanded="servicesOpen.toString()"
                                        aria-controls="services-menu-mobile"
                                    >
                                        <span>{{ __('Services') }}</span>
                                        <svg class="h-5 w-5 shrink-0 transition" :class="{ 'rotate-180': servicesOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>

                                {{-- Desktop: link + chevron --}}
                                <div class="hidden items-center gap-1 lg:flex">
                                    <a
                                        href="{{ site_route('services') }}"
                                        class="site-navbar__link block py-2 {{ $routeActive('services') }}"
                                    >{{ __('Services') }}</a>
                                    <button
                                        type="button"
                                        class="site-navbar__link inline-flex items-center justify-center rounded-md p-1"
                                        @click.prevent="toggleServices()"
                                        :aria-expanded="servicesOpen.toString()"
                                        aria-haspopup="true"
                                        aria-controls="services-menu"
                                        aria-label="{{ __('Toggle services menu') }}"
                                    >
                                        <svg class="h-4 w-4 transition" :class="{ 'rotate-180': servicesOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>

                                {{-- Mobile grouped accordion --}}
                                <div
                                    id="services-menu-mobile"
                                    x-cloak
                                    x-show="servicesOpen"
                                    x-collapse
                                    class="af-mobile-services mb-2 mt-1 rounded-2xl border border-surface-200 bg-surface-50/80 p-2 lg:hidden"
                                >
                                    @foreach ($serviceGroups as $group)
                                        <div @class(['mt-3' => ! $loop->first])>
                                            <p class="px-3 pb-1 pt-2 text-[11px] font-bold uppercase tracking-[0.14em] text-[color:var(--site-theme,#C99445)]">{{ $group['label'] }}</p>
                                            <ul class="space-y-0.5">
                                                @foreach ($group['items'] as $item)
                                                    <li>
                                                        <a
                                                            href="{{ site_route('services.show', ['service' => $item['slug']]) }}"
                                                            class="af-mobile-services__item group"
                                                            @click="closeAll()"
                                                        >
                                                            <span class="min-w-0 flex-1">
                                                                <span class="block text-base font-semibold text-navy-900">{{ $item['title'] }}</span>
                                                            </span>
                                                            <span class="af-mobile-services__arrow" aria-hidden="true">→</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach

                                    <div class="mt-3 grid gap-2 border-t border-surface-200 p-2 pt-3">
                                        <a href="{{ site_route('services') }}" class="inline-flex min-h-14 items-center justify-center rounded-xl border border-surface-200 bg-white px-4 text-sm font-semibold text-navy-900" @click="closeAll()">
                                            {{ __('View All Services') }}
                                        </a>
                                        <a href="{{ site_route('quote') }}" class="btn btn-primary min-h-14 w-full justify-center" @click="closeAll()">
                                            {{ __('Get a Finance Quote') }}
                                        </a>
                                    </div>
                                </div>

                                {{-- Desktop mega menu --}}
                                <div
                                    id="services-menu"
                                    role="region"
                                    aria-label="{{ __('Services') }}"
                                    x-cloak
                                    x-show="servicesOpen"
                                    x-transition.opacity.duration.180ms
                                    class="af-mega max-lg:!hidden lg:absolute lg:left-1/2 lg:top-full lg:z-50 lg:mt-1 lg:w-[min(960px,calc(100vw-2rem))] lg:-translate-x-1/2"
                                    @click.stop
                                >
                                    <div class="af-mega__panel">
                                        <div class="grid gap-8 md:grid-cols-3">
                                            @foreach ($serviceGroups as $group)
                                                <div>
                                                    <p class="af-mega__label">{{ $group['label'] }}</p>
                                                    <ul class="mt-4 space-y-1">
                                                        @foreach ($group['items'] as $item)
                                                            <li>
                                                                <a
                                                                    href="{{ site_route('services.show', ['service' => $item['slug']]) }}"
                                                                    class="af-mega__item group"
                                                                    @click="closeAll()"
                                                                >
                                                                    <span class="min-w-0 flex-1">
                                                                        <span class="af-mega__item-title">{{ $item['title'] }}</span>
                                                                        <span class="af-mega__item-desc">{{ $item['description'] }}</span>
                                                                    </span>
                                                                    <span class="af-mega__item-arrow" aria-hidden="true">→</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="af-mega__footer">
                                            <p class="text-sm text-slate-600">{{ __('Need help choosing the right finance solution?') }}</p>
                                            <div class="flex flex-wrap items-center justify-end gap-4">
                                                <a href="{{ site_route('services') }}" class="text-sm font-semibold text-navy-900 hover:text-[color:var(--af-copper,#C99445)]" @click="closeAll()">{{ __('View All Services') }} →</a>
                                                <a href="{{ site_route('quote') }}" class="btn btn-primary" @click="closeAll()">{{ __('Get a Finance Quote') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <a href="{{ site_route('industries') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('industries') }}" @click="closeAll()">{{ __('Industries') }}</a>
                            </li>
                            <li>
                                <a href="{{ site_route('why-choose-us') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('why-choose-us') }}" @click="closeAll()">{{ __('Why Choose Us') }}</a>
                            </li>
                            <li>
                                <a href="{{ site_route('resources') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('resources') }}" @click="closeAll()">{{ __('Resources') }}</a>
                            </li>
                        @else
                            <li>
                                <a href="{{ site_route('services') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('services') }}" @click="closeAll()">{{ __('Services') }}</a>
                            </li>
                        @endif

                        <li>
                            <a href="{{ site_route('contact') }}" class="site-navbar__link site-navbar__touch-link {{ $routeActive('contact') }}" @click="closeAll()">{{ __('Contact') }}</a>
                        </li>
                        <li class="mt-1 border-t border-surface-200 pt-2 lg:mt-0 lg:border-0 lg:pt-0">
                            <a href="{{ site_url('main-site') }}" class="site-navbar__link site-navbar__touch-link text-[color:var(--site-theme,#C99445)]" @click="closeAll()">{{ __('Back to Group') }}</a>
                        </li>
                    @endif
                </ul>

                @if ($isAssetFinance)
                    <div class="sticky bottom-0 -mx-4 mt-3 border-t border-surface-200 bg-white px-4 py-3 lg:static lg:mx-0 lg:mt-0 lg:border-0 lg:bg-transparent lg:p-0 lg:pl-2">
                        <a href="{{ site_route('quote') }}" class="btn btn-primary flex min-h-12 w-full items-center justify-center whitespace-nowrap lg:w-auto" @click="closeAll()">
                            {{ __('Get a Finance Quote') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>
</header>
