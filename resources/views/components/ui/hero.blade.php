@props([
    'title' => null,
    'subtitle' => null,
    'primaryCta' => null,
    'primaryUrl' => null,
    'secondaryCta' => null,
    'secondaryUrl' => null,
])

<section @class([
    'hero-premium relative overflow-hidden bg-navy-950 text-white',
    'hero-premium--lead' => ! $title && isset($companies),
])>
    {{-- Ambient background --}}
    <div class="hero-premium__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
    <div class="hero-premium__orb hero-premium__orb--gold pointer-events-none absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full opacity-40 blur-3xl" aria-hidden="true"></div>
    <div class="hero-premium__orb hero-premium__orb--navy pointer-events-none absolute -bottom-40 -left-20 h-[24rem] w-[24rem] rounded-full opacity-50 blur-3xl" aria-hidden="true"></div>
    <div class="hero-premium__grid pointer-events-none absolute inset-0 opacity-[0.04]" aria-hidden="true"></div>

    <div class="container-site relative">
        @if ($title)
            {{-- Intro --}}
            <div class="hero-premium__intro mx-auto max-w-4xl pt-16 text-center md:pt-20 lg:pt-24">
                @if ($subtitle)
                    <p class="hero-premium__eyebrow">{{ $subtitle }}</p>
                @endif
                <h1 class="hero-premium__title">{{ $title }}</h1>
                @if ($slot->isNotEmpty())
                    <p class="hero-premium__lead">{{ $slot }}</p>
                @endif
                @if ($primaryCta && $primaryUrl)
                    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <a href="{{ $primaryUrl }}" class="btn btn-primary btn-lg shadow-lg shadow-gold-500/20">{{ $primaryCta }}</a>
                        @if ($secondaryCta && $secondaryUrl)
                            <a href="{{ $secondaryUrl }}" class="btn btn-secondary btn-lg">{{ $secondaryCta }}</a>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        {{-- Company cards --}}
        @isset($companies)
            <div
                id="companies"
                @class([
                    'hero-premium__companies',
                    'hero-premium__companies--lead' => ! $title,
                    'pb-16 pt-16 md:pb-20 md:pt-20 lg:pb-24 lg:pt-24' => $title,
                ])
            >
                <div class="hero-premium__companies-heading mx-auto max-w-2xl text-center">
                    <p class="hero-premium__eyebrow hero-premium__eyebrow--light">{{ __('Our Group') }}</p>
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-white md:text-3xl lg:text-4xl">
                        {{ __('Three Specialised Companies') }}
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-white/65 md:text-lg">
                        {{ __('Each brand under Canberra Financial Group delivers focused expertise with the personal service you deserve.') }}
                    </p>
                </div>

                <div class="hero-premium__companies-grid grid gap-4 md:grid-cols-3 lg:gap-6">
                    {{ $companies }}
                </div>
            </div>
        @endisset
    </div>
</section>
