@extends('layouts.master')

@section('title', 'Business Advisory Canberra')
@section('meta_description', 'CBR Advisory helps business owners improve cash flow, understand their numbers, plan growth and make confident business decisions.')
@section('canonical', site_url('/'))

@section('content')
    <section class="relative overflow-hidden bg-navy-950 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(201,162,39,0.22),transparent_35%),radial-gradient(circle_at_bottom_right,rgba(15,35,65,0.9),transparent_45%)]"></div>
        <div class="container-site relative py-20 lg:py-28">
            <div class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-400">CBR Advisory</p>
                    <h1 class="mt-5 max-w-4xl font-display text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Practical Business Advisory for Smarter Decisions
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-300">
                        We help business owners understand their numbers, improve cash flow, plan growth and make confident financial decisions.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Book a Consultation</a>
                        <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg">Explore Services</a>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/10 p-6 shadow-2xl shadow-black/20 backdrop-blur">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gold-300">Advisory Focus</p>
                    <div class="mt-6 grid gap-4">
                        @foreach ([
                            ['Cash flow clarity', 'Forecast income, costs and working capital so decisions are easier.'],
                            ['Better reporting', 'Turn financial data into simple reports business owners can use.'],
                            ['Growth planning', 'Plan people, systems, pricing and funding before pressure builds.'],
                        ] as [$title, $text])
                            <div class="rounded-2xl border border-white/10 bg-navy-950/40 p-5">
                                <h2 class="text-base font-semibold text-white">{{ $title }}</h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <x-ui.section-heading eyebrow="Services" title="Advisory support for better business decisions" />
                <a href="{{ site_route('services') }}" class="link-gold text-sm font-semibold">View all services</a>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <a href="{{ site_route('services.show', ['service' => $service->slug]) }}" class="card-premium group block h-full">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-gold-500/10 text-gold-600 transition group-hover:bg-gold-500 group-hover:text-navy-950">
                            <x-ui.icon :name="$service->icon ?? 'briefcase'" />
                        </div>
                        <h3 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">{{ $service->title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $service->short_description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-surface-50">
        <div class="container-site">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold-600">Who We Help</p>
                    <h2 class="mt-3 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Built for owners who need clarity</h2>
                    <p class="mt-4 leading-relaxed text-slate-600">We work with business owners who want practical advice, cleaner reporting and a plan they can act on.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach (['Startups planning structure and setup', 'Growing businesses managing cash flow', 'Established businesses improving reporting', 'Owners preparing for sale or succession'] as $item)
                        <div class="rounded-2xl border border-surface-200 bg-white p-5 text-sm font-semibold text-navy-900 shadow-sm">{{ $item }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <x-ui.section-heading eyebrow="Why Choose Us" title="Practical advice without unnecessary jargon" />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Clear numbers', 'We help you understand what your reports mean and what to do next.'],
                    ['Forward planning', 'We focus on cash flow, structure and decisions before they become urgent.'],
                    ['Long-term support', 'We work alongside owners as the business changes and grows.'],
                ] as [$title, $text])
                    <div class="card-premium">
                        <h3 class="text-lg font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-navy-950 text-white">
        <div class="container-site">
            <x-ui.section-heading eyebrow="Process" title="A simple advisory process" :light="true" />
            <div class="mt-12 grid gap-6 md:grid-cols-4">
                @foreach ([
                    ['01', 'Understand', 'We learn your business, goals, numbers and current pressure points.'],
                    ['02', 'Review', 'We review structure, reports, cash flow and key obligations.'],
                    ['03', 'Plan', 'We agree on practical actions and priorities.'],
                    ['04', 'Support', 'We provide regular check-ins, reporting and decision support.'],
                ] as [$step, $title, $text])
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <span class="text-sm font-semibold text-gold-400">{{ $step }}</span>
                        <h3 class="mt-4 text-lg font-semibold text-white">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="section-padding bg-surface-50">
            <div class="container-site">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <x-ui.section-heading eyebrow="Resources" title="Business insights for owners" />
                    <a href="{{ site_route('resources') }}" class="link-gold text-sm font-semibold">View all resources</a>
                </div>
                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <x-ui.article-card :article="$article" route-name="resources.show" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section-padding bg-white">
            <div class="container-site">
                <x-ui.section-heading eyebrow="Testimonials" title="What clients say" />
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <x-ui.testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section class="section-padding bg-surface-50" x-data="{ open: 0 }">
            <div class="container-site max-w-3xl">
                <x-ui.section-heading eyebrow="FAQ" title="Common advisory questions" />
                <div class="mt-10 space-y-3">
                    @foreach ($faqs as $index => $faq)
                        <div class="card-premium !p-0 overflow-hidden">
                            <button type="button" class="flex w-full items-center justify-between px-6 py-4 text-left font-semibold" @click="open = open === {{ $index }} ? null : {{ $index }}">
                                {{ $faq->question }}
                                <svg class="h-5 w-5 text-gold-500 transition" :class="open === {{ $index }} && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === {{ $index }}" x-collapse x-cloak class="border-t border-surface-200 px-6 py-4 text-sm text-slate-600">{{ $faq->answer }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="rounded-3xl bg-navy-950 p-8 text-center text-white md:p-12">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold-400">Book a consultation</p>
                <h2 class="mt-3 font-display text-3xl font-semibold text-white md:text-4xl">Ready to make clearer business decisions?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-slate-300">Talk to CBR Advisory about practical support for cash flow, structure, reporting and growth planning.</p>
                <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg mt-8">Book a Consultation</a>
            </div>
        </div>
    </section>
@endsection
