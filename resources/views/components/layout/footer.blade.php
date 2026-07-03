@php
    use App\Enums\SiteKey;
    use App\Models\Service;
    $site = current_site();
    $isMain = $site === SiteKey::MainSite;
    $footerServices = Service::query()
        ->forSite($site)
        ->published()
        ->orderBy('display_order')
        ->limit(5)
        ->get();
@endphp

<footer class="site-footer" role="contentinfo">
    <div class="container-site section-padding pb-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <p class="font-display text-xl font-semibold text-white">{{ site_config('name') }}</p>
                <p class="mt-4 text-sm leading-relaxed text-white/70">
                    {{ site_config('seo.description') }}
                </p>
            </div>

            <div>
                <h2 class="site-footer__heading">{{ __('Quick Links') }}</h2>
                <ul class="space-y-2">
                    <li><a href="{{ site_route('home') }}" class="site-footer__link">{{ __('Home') }}</a></li>
                    @if ($isMain)
                        <li><a href="{{ site_route('contact') }}" class="site-footer__link">{{ __('Contact') }}</a></li>
                        @foreach (subsites() as $subsiteKey => $subsite)
                            <li><a href="{{ site_url($subsiteKey) }}" class="site-footer__link">{{ $subsite['name'] }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ site_route('about') }}" class="site-footer__link">{{ __('About') }}</a></li>
                        <li><a href="{{ site_route('services') }}" class="site-footer__link">{{ __('Services') }}</a></li>
                        @if ($site === SiteKey::CbrAdvisory)
                            <li><a href="{{ site_route('team') }}" class="site-footer__link">{{ __('Team') }}</a></li>
                            <li><a href="{{ site_route('resources') }}" class="site-footer__link">{{ __('Resources') }}</a></li>
                        @endif
                        <li><a href="{{ site_route('contact') }}" class="site-footer__link">{{ __('Contact') }}</a></li>
                        <li><a href="{{ site_url('main-site') }}" class="site-footer__link">{{ __('Canberra Financial Group') }}</a></li>
                    @endif
                </ul>
            </div>

            @if ($footerServices->isNotEmpty() && ! $isMain)
                <div>
                    <h2 class="site-footer__heading">{{ __('Services') }}</h2>
                    <ul class="space-y-2">
                        @foreach ($footerServices as $service)
                            <li>
                                <a href="{{ $site === SiteKey::CbrAdvisory ? site_route('services.show', ['service' => $service->slug]) : site_route('services').'#'.$service->slug }}" class="site-footer__link">{{ $service->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <h2 class="site-footer__heading">{{ __('Contact') }}</h2>
                <ul class="space-y-3 text-sm text-white/70">
                    @if ($address = site_setting('office_address'))
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $address }}</span>
                        </li>
                    @endif
                    @if ($phone = site_setting('contact_phone'))
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="site-footer__link">{{ $phone }}</a>
                        </li>
                    @endif
                    @if ($email = site_setting('contact_email'))
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $email }}" class="site-footer__link">{{ $email }}</a>
                        </li>
                    @endif
                </ul>
            </div>

            @if ($site === SiteKey::CbrAdvisory)
                <div class="md:col-span-2 lg:col-span-4 rounded-2xl border border-white/10 bg-white/5 p-5 text-xs leading-relaxed text-white/60">
                    <p>The information on this website is general in nature and does not consider your personal or business circumstances. Please speak with a qualified adviser before making financial, tax or business decisions.</p>
                    <div class="mt-3 flex flex-wrap gap-4">
                        <a href="{{ site_url('/privacy-policy') }}" class="site-footer__link">{{ __('Privacy Policy') }}</a>
                        <a href="{{ site_url('/terms') }}" class="site-footer__link">{{ __('Terms of Use') }}</a>
                        <a href="{{ site_url('/disclaimer') }}" class="site-footer__link">{{ __('Disclaimer') }}</a>
                    </div>
                </div>
            @endif
        </div>

        <div class="site-footer__bottom mt-12 flex flex-col items-center justify-between gap-4 md:flex-row">
            <p>&copy; {{ date('Y') }} {{ site_config('name') }}. {{ __('All rights reserved.') }}</p>
            <p class="text-xs">{{ $site === SiteKey::CbrAdvisory ? __('Business advisory, tax advisory and strategic support') : __('Australian Financial Services') }}</p>
        </div>
    </div>
</footer>
