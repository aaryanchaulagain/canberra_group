@extends('layouts.master')

@section('content')
    <x-ui.hero>
        <x-slot:companies>
            @foreach (subsites() as $subsiteKey => $subsite)
                <x-ui.company-card :site-key="$subsiteKey" variant="hero" />
            @endforeach
        </x-slot:companies>
    </x-ui.hero>

    <section class="section-padding bg-surface-50">
        <div class="container-site">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <x-ui.section-heading
                        align="left"
                        eyebrow="Why Choose Us"
                        title="A Partner You Can Trust"
                        description="We combine institutional-grade expertise with the personalised attention of a boutique firm."
                    />
                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            'Licensed professionals with deep Australian market expertise',
                            'Transparent advice with your best interests at heart',
                            'Integrated services across accounting, home lending and asset finance',
                            'Long-term relationships built on integrity and results',
                        ] as $item)
                            <li class="flex gap-3 text-sm text-slate-700">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    @foreach ([['25+', 'Years Experience'], ['4', 'Specialist Brands'], ['10k+', 'Clients Served'], ['98%', 'Client Satisfaction']] as [$stat, $label])
                        <div class="card-premium text-center">
                            <p class="font-display text-3xl font-semibold text-gold-600">{{ $stat }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section-padding bg-white">
            <div class="container-site">
                <x-ui.section-heading
                    eyebrow="Testimonials"
                    title="What Our Clients Say"
                />
                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <x-ui.testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="services" class="section-padding bg-surface-50">
        <div class="container-site">
            <x-ui.section-heading
                eyebrow="Group Services"
                title="Comprehensive Financial Solutions"
                description="From strategic planning to day-to-day compliance, our group delivers end-to-end support."
            />
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($services as $service)
                    <x-ui.service-card :service="$service" />
                @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('Services coming soon.') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <x-ui.cta
        title="Ready to Work With Us?"
        description="Speak with our team to find the right specialist company for your needs."
        button-text="Get in Touch"
        :button-url="site_route('contact')"
    />
@endsection
