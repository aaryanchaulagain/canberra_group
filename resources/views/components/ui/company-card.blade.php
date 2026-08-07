@props([
    'siteKey',
    'variant' => 'default',
])

@php
    use App\Enums\SiteKey;
    $key = $siteKey instanceof SiteKey ? $siteKey : SiteKey::from($siteKey);
    $name = site_config('name', $key);
    $cardLabel = site_config('card_label', $key) ?? $name;
    $description = site_config('seo.description', $key);
    $themeColor = site_config('theme_color', $key);
    $services = site_config('key_services', $key) ?? [];
    $ctaLabel = site_config('card_cta', $key) ?? __('Visit Website');
    $logo = site_config('logo', $key);
    $hasLogo = is_string($logo) && is_file(public_path($logo));
    $initials = collect(explode(' ', $name))->map(fn ($w) => substr($w, 0, 1))->take(3)->join('');
    $isHero = $variant === 'hero';
@endphp

<a
    href="{{ site_url($key->value) }}"
    {{ $attributes->merge([
        'class' => $isHero
            ? 'company-card company-card--hero group block h-full'
            : 'company-card group block h-full',
    ]) }}
    style="--company-theme: {{ $themeColor }}"
>
  @if ($isHero)
    <div class="company-card__glow" aria-hidden="true"></div>
  @endif

    <div class="company-card__accent" aria-hidden="true"></div>

    <div class="relative flex h-full flex-col {{ $isHero ? 'p-7 lg:p-8' : 'p-6 md:p-8' }}">
        <div class="mb-6 flex items-start justify-between gap-4">
            <div class="flex min-w-0 flex-1 items-center gap-3">
                @if ($hasLogo)
                    <div class="company-card__logo-wrap shrink-0">
                        <img
                            src="{{ site_logo_url($key) }}"
                            alt="{{ $name }}"
                            class="company-card__logo {{ $isHero ? 'company-card__logo--hero' : '' }}"
                            width="140"
                            height="40"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <h3 class="company-card__title min-w-0 leading-tight">{{ $cardLabel }}</h3>
                @else
                    <div class="company-card__badge">
                        <span>{{ $initials }}</span>
                    </div>
                    <h3 class="company-card__title min-w-0">{{ $cardLabel }}</h3>
                @endif
            </div>

            <span class="company-card__arrow" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 17L17 7M17 7H7M17 7v10"/>
                </svg>
            </span>
        </div>

        <p class="company-card__description">{{ $description }}</p>

        @if (! empty($services))
            <ul class="company-card__services mt-auto space-y-2.5 pt-6">
                @foreach ($services as $service)
                    <li class="company-card__service-item flex items-center gap-3 text-sm">
                        <span class="company-card__service-icon" aria-hidden="true">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        {{ $service }}
                    </li>
                @endforeach
            </ul>
        @endif

        <span class="company-card__cta {{ $isHero ? 'company-card__cta--hero' : '' }} mt-8 inline-flex w-full items-center justify-center gap-2 text-sm font-semibold">
            {{ $ctaLabel }}
            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </span>
    </div>
</a>
