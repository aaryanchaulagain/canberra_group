@extends('layouts.master')

@php
    $featured = [
        [
            'label' => 'Construction & Civil',
            'heading' => 'Finance for the Equipment That Keeps Projects Moving.',
            'copy' => [
                'Construction and civil businesses often depend on high-value equipment to deliver projects efficiently and safely.',
                'CBR Asset Finance can assist with finance enquiries for eligible vehicles, machinery and equipment used across construction, excavation, earthmoving and civil operations.',
            ],
            'assets' => ['Excavators', 'Loaders', 'Skid steers', 'Compact equipment', 'Trucks', 'Trailers', 'Utes and commercial vehicles', 'Material handling equipment', 'Other eligible construction machinery'],
            'cta' => 'Explore Construction Equipment Finance',
            'slug' => 'construction-equipment-finance',
            'image' => 'machinery.svg',
            'theme' => 'light',
            'image_side' => 'left',
        ],
        [
            'label' => 'Transport & Logistics',
            'heading' => 'Finance That Helps Keep Your Fleet Moving.',
            'copy' => [
                'Transport and logistics businesses rely on dependable vehicles and equipment to keep goods, people and operations moving.',
                'Whether you are replacing an existing vehicle, adding capacity or expanding a fleet, we can help you explore finance options for eligible commercial transport assets.',
            ],
            'assets' => ['Prime movers', 'Rigid trucks', 'Trailers', 'Delivery vehicles', 'Commercial vans', 'Fleet vehicles', 'Selected specialised transport equipment'],
            'cta' => 'Explore Truck & Commercial Vehicle Finance',
            'slug' => 'truck-finance',
            'image' => 'truck.svg',
            'theme' => 'dark',
            'image_side' => 'right',
        ],
        [
            'label' => 'Trades & Services',
            'heading' => 'The Vehicles and Tools You Need to Get the Job Done.',
            'copy' => [
                'Trades and service businesses often depend on reliable vehicles, tools and equipment every day.',
                'We can assist with finance enquiries for eligible assets used by electricians, plumbers, builders, maintenance businesses, contractors and other service operators.',
            ],
            'assets' => ['Utes', 'Vans', 'Work vehicles', 'Trade tools', 'Specialist equipment', 'Generators', 'Technology', 'Other eligible business assets'],
            'cta' => 'Explore Vehicle & Equipment Finance',
            'slug' => 'vehicle-finance',
            'image' => 'vehicle.svg',
            'theme' => 'white',
            'image_side' => 'left',
        ],
        [
            'label' => 'Agriculture',
            'heading' => 'Finance for Productive Agricultural Assets.',
            'copy' => [
                'Agricultural businesses rely on equipment that can handle demanding operating conditions and seasonal requirements.',
                'CBR Asset Finance can assist with finance enquiries for eligible machinery, vehicles and equipment used across agricultural operations.',
            ],
            'assets' => ['Tractors', 'Implements', 'Farm vehicles', 'Agricultural machinery', 'Material handling equipment', 'Selected specialised equipment'],
            'cta' => 'Explore Agricultural Equipment Finance',
            'slug' => 'agricultural-equipment-finance',
            'image' => 'used-assets.svg',
            'theme' => 'warm',
            'image_side' => 'right',
        ],
        [
            'label' => 'Healthcare',
            'heading' => 'Finance for Specialist Healthcare Equipment.',
            'copy' => [
                'Medical, dental and allied-health practices may require significant investment in specialist technology and equipment.',
                'We can help practices explore finance options for eligible assets required to support patient care, professional services and business operations.',
            ],
            'assets' => ['Medical equipment', 'Dental equipment', 'Diagnostic technology', 'Treatment equipment', 'Practice technology', 'Office equipment', 'Specialist clinical assets'],
            'cta' => 'Explore Medical Equipment Finance',
            'slug' => 'medical-equipment-finance',
            'image' => 'equipment.svg',
            'theme' => 'light',
            'image_side' => 'left',
        ],
        [
            'label' => 'Manufacturing',
            'heading' => 'Finance for Equipment That Supports Production.',
            'copy' => [
                'Manufacturing businesses often rely on machinery and specialised equipment to improve capacity, productivity and operational efficiency.',
            ],
            'assets' => ['Manufacturing machinery', 'Production equipment', 'Forklifts', 'Material handling equipment', 'Industrial technology', 'Specialist machinery', 'Commercial vehicles'],
            'cta' => 'Explore Machinery Finance',
            'slug' => 'machinery-finance',
            'image' => 'machinery.svg',
            'theme' => 'dark',
            'image_side' => 'right',
            'assets_intro' => 'Finance enquiries may involve:',
        ],
    ];

    $additional = [
        ['num' => '07', 'title' => 'Hospitality', 'copy' => 'Commercial kitchen equipment, vehicles and eligible business assets.', 'slug' => 'equipment-finance'],
        ['num' => '08', 'title' => 'Retail', 'copy' => 'Technology, equipment and commercial business assets.', 'slug' => 'equipment-finance'],
        ['num' => '09', 'title' => 'Professional Services', 'copy' => 'Vehicles, office systems and technology equipment.', 'slug' => 'technology-equipment-finance'],
        ['num' => '10', 'title' => 'Property & Maintenance', 'copy' => 'Vehicles and equipment used in property and maintenance work.', 'slug' => 'vehicle-finance'],
        ['num' => '11', 'title' => 'Mining Support', 'copy' => 'Eligible support vehicles, plant and specialised equipment.', 'slug' => 'machinery-finance'],
        ['num' => '12', 'title' => 'Small & Medium Business', 'copy' => 'Practical finance conversations for SMEs investing in growth assets.', 'slug' => 'equipment-finance'],
    ];
@endphp

@section('title', 'Industries We Support | Asset Finance Canberra | CBR Asset Finance')
@section('meta_description', 'Explore asset finance solutions for construction, transport, trades, agriculture, healthcare, manufacturing and other Australian industries.')
@section('canonical', site_url('/industries'))

@section('content')
    {{-- Hero --}}
    <section class="af-dark relative overflow-hidden">
        <div class="container-site relative grid gap-10 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-20">
            <div>
                <p class="af-eyebrow">Industries We Support</p>
                <h1 class="af-industries-hero-title mt-5 max-w-2xl font-display font-semibold text-white">
                    Asset Finance for the Industries That Keep Australia Moving.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                    Every industry depends on different vehicles, equipment and machinery. At CBR Asset Finance, we take the time to understand the assets your business relies on and help you explore finance options suited to your circumstances.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Discuss Your Finance Needs</a>
                    <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Finance Solutions</a>
                </div>
            </div>

            <div class="af-industries-hero-visual">
                <div class="af-industries-hero-visual__main overflow-hidden rounded-[1.4rem]">
                    <img src="{{ asset('images/cbr-advisory/about/machinery.svg') }}" alt="Construction and industrial machinery" class="aspect-[5/4] w-full object-cover" width="800" height="640" decoding="async">
                </div>
                <div class="af-industries-hero-visual__stack">
                    <div class="overflow-hidden rounded-[1rem]">
                        <img src="{{ asset('images/cbr-advisory/about/truck.svg') }}" alt="Commercial truck and logistics vehicle" class="aspect-[16/10] w-full object-cover" width="480" height="300" loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-[1rem]">
                        <img src="{{ asset('images/cbr-advisory/about/equipment.svg') }}" alt="Professional and specialist equipment" class="aspect-[16/10] w-full object-cover" width="480" height="300" loading="lazy" decoding="async">
                    </div>
                </div>
                <aside class="af-industries-hero-label" aria-label="Industry-focused finance categories">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--af-copper-soft)]">Industry-Focused Finance</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-200">
                        @foreach (['Vehicles', 'Equipment', 'Machinery', 'Specialised Assets'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- Intro --}}
    <section class="af-industries-section bg-[#F8F8F5]">
        <div class="container-site grid gap-10 lg:grid-cols-[0.9fr_1.4fr] lg:gap-16">
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Built Around Your Industry</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Different Businesses. Different Assets. Different Needs.</h2>
            </div>
            <div>
                <p class="text-lg leading-relaxed text-slate-700">No two industries use assets in exactly the same way.</p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    A construction business may depend on excavators and loaders. A transport operator may require trucks and trailers. A medical practice may invest in specialised equipment, while a trades business may need vehicles, tools and technology.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    That is why our approach begins with understanding what you are purchasing, how the asset will support your operations and what you want the investment to achieve.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    We can help businesses explore finance options for eligible new and used assets across a broad range of industries, subject to individual circumstances and lender criteria.
                </p>

                <div class="af-industries-principles mt-10">
                    @foreach ([
                        ['Understand', 'Your operating environment.'],
                        ['Match', 'The finance enquiry to the asset.'],
                        ['Support', 'Your next stage of investment.'],
                    ] as [$title, $text])
                        <div class="af-industries-principles__item">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">{{ $title }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Featured industries --}}
    @foreach ($featured as $industry)
        @php
            $bg = match ($industry['theme']) {
                'dark' => 'af-dark',
                'warm' => 'bg-[#EEF1F4]',
                'white' => 'bg-white',
                default => 'bg-[#F8F8F5]',
            };
            $isDark = $industry['theme'] === 'dark';
            $imageFirst = $industry['image_side'] === 'left';
        @endphp
        <section class="af-industries-section {{ $bg }}">
            <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-14">
                <div class="af-industries-photo overflow-hidden rounded-[1.5rem] {{ $imageFirst ? '' : 'lg:order-2' }}">
                    <img
                        src="{{ asset('images/cbr-advisory/about/'.$industry['image']) }}"
                        alt="{{ $industry['label'] }} assets"
                        class="aspect-[5/4] w-full object-cover transition duration-500"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div class="{{ $imageFirst ? '' : 'lg:order-1' }}">
                    <p class="af-eyebrow {{ $isDark ? '' : '!text-[color:var(--af-copper)]' }}">{{ $industry['label'] }}</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold md:text-4xl {{ $isDark ? 'text-white' : 'text-navy-900' }}">
                        {{ $industry['heading'] }}
                    </h2>
                    @foreach ($industry['copy'] as $paragraph)
                        <p class="mt-4 leading-relaxed {{ $isDark ? 'text-slate-300' : 'text-slate-600' }}">{{ $paragraph }}</p>
                    @endforeach
                    <p class="mt-6 text-xs font-semibold uppercase tracking-[0.16em] {{ $isDark ? 'text-[color:var(--af-copper-soft)]' : 'text-[color:var(--af-copper)]' }}">
                        {{ $industry['assets_intro'] ?? 'Assets may include' }}
                    </p>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($industry['assets'] as $asset)
                            <li class="{{ $isDark ? 'rounded-md border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-200' : 'af-about-chip' }}">{{ $asset }}</li>
                        @endforeach
                    </ul>
                    <a
                        href="{{ site_route('services.show', ['service' => $industry['slug']]) }}"
                        class="mt-7 inline-flex items-center gap-2 text-sm font-semibold transition hover:gap-3 {{ $isDark ? 'text-[color:var(--af-copper-soft)]' : 'text-navy-900 hover:text-[color:var(--af-copper)]' }}"
                    >
                        {{ $industry['cta'] }} <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
    @endforeach

    {{-- Additional industries --}}
    <section class="af-industries-section bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Additional Industries</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance Support Across More Australian Businesses.</h2>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Beyond the industries above, we can also discuss finance enquiries for a wider range of commercial operations — subject to eligibility and lender criteria.
                </p>
            </div>

            <div class="mt-10 border-t border-surface-200">
                @foreach ($additional as $row)
                    <a href="{{ site_route('services.show', ['service' => $row['slug']]) }}" class="af-industries-row group">
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-baseline gap-x-4 gap-y-1">
                                <span class="font-display text-xl text-navy-900 transition group-hover:text-[color:var(--af-copper)] md:text-2xl">{{ $row['title'] }}</span>
                                <span class="font-display text-sm text-[color:var(--af-copper)]">{{ $row['num'] }}</span>
                            </span>
                            <span class="mt-2 block max-w-xl text-sm leading-relaxed text-slate-600">{{ $row['copy'] }}</span>
                        </span>
                        <span class="shrink-0 text-[color:var(--af-copper)] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="af-dark af-industries-section">
        <div class="container-site max-w-3xl text-center">
            <p class="af-eyebrow">Don't See Your Industry?</p>
            <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Tell Us What Your Business Needs Next.</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                Asset finance is not limited to the industries listed above. If your business is investing in an eligible vehicle, machine or piece of equipment, speak with our team about your requirements.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Discuss Your Asset</a>
                <a href="{{ site_route('services') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    View All Services <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endsection
