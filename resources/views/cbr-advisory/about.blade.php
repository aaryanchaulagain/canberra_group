@extends('layouts.master')

@php
    $ceoName = filled($ceo['name'] ?? null) ? $ceo['name'] : null;
    $ceoTitle = $ceo['title'] ?? 'Chief Executive Officer';
    $ceoQuote = $ceo['quote'] ?? '';
    $ceoBio = $ceo['bio'] ?? null;
    $ceoImage = $ceo['image_url'] ?? asset('images/cbr-advisory/about/ceo-placeholder.svg');
    $ceoAlt = $ceoName
        ? $ceoName.', '.$ceoTitle.' of CBR Asset Finance'
        : 'Chief Executive Officer portrait placeholder for CBR Asset Finance';
    $teamMembers = $teamMembers ?? collect();
    $aboutContent = $aboutContent ?? [];

    $financeTiles = [
        ['title' => 'Vehicle Finance', 'copy' => 'Cars, utes, vans and commercial vehicles.', 'slug' => 'vehicle-finance', 'image' => 'vehicle.svg'],
        ['title' => 'Equipment Finance', 'copy' => 'Equipment for trades, hospitality, retail and professional services.', 'slug' => 'equipment-finance', 'image' => 'equipment.svg'],
        ['title' => 'Machinery Finance', 'copy' => 'Construction, earthmoving, manufacturing and specialised machinery.', 'slug' => 'machinery-finance', 'image' => 'machinery.svg'],
        ['title' => 'Truck & Commercial Vehicle Finance', 'copy' => 'Trucks, trailers, delivery vehicles and fleet assets.', 'slug' => 'truck-finance', 'image' => 'truck.svg'],
    ];

    $extraFinance = [
        ['title' => 'Medical Equipment', 'slug' => 'medical-equipment-finance'],
        ['title' => 'Agricultural Equipment', 'slug' => 'agricultural-equipment-finance'],
        ['title' => 'Technology & Office Equipment', 'slug' => 'technology-equipment-finance'],
        ['title' => 'Asset Refinance', 'slug' => 'asset-refinance'],
    ];

    $industryRows = [
        ['title' => 'Construction & Civil', 'copy' => 'Machinery, vehicles and specialised equipment used across construction and civil projects.'],
        ['title' => 'Transport & Logistics', 'copy' => 'Trucks, trailers, vans, delivery vehicles and other commercial transport assets.'],
        ['title' => 'Trades & Services', 'copy' => 'Utes, vans, tools and equipment required by trades and service businesses.'],
        ['title' => 'Healthcare', 'copy' => 'Medical, dental and allied-health equipment.'],
        ['title' => 'Agriculture', 'copy' => 'Tractors, machinery, vehicles and other productive agricultural assets.'],
        ['title' => 'Manufacturing', 'copy' => 'Machinery, production equipment and specialised commercial assets.'],
        ['title' => 'Hospitality & Retail', 'copy' => 'Commercial equipment and other eligible assets required for day-to-day operations.'],
        ['title' => 'Professional Services', 'copy' => 'Vehicles, technology and business equipment.'],
    ];

    $whyItems = [
        ['num' => '01', 'title' => 'Business-Focused Approach', 'text' => 'We take the time to understand not only what you\'re purchasing, but how that asset fits into your business and future plans.'],
        ['num' => '02', 'title' => 'Clear Communication', 'text' => 'Finance can involve unfamiliar terminology and important decisions. We aim to explain relevant information clearly so you understand what you\'re considering.'],
        ['num' => '03', 'title' => 'A Wide Range of Assets', 'text' => 'From vehicles and trucks to machinery and specialised equipment, we can assist with a broad range of asset finance enquiries.'],
        ['num' => '04', 'title' => 'Personal Service', 'text' => 'We believe finance should still feel personal. Our aim is to keep you informed throughout the process and make it clear what happens next.'],
        ['num' => '05', 'title' => 'Connected Expertise', 'text' => 'Being part of Canberra Financial Group connects CBR Asset Finance with a broader network of financial services and expertise.'],
    ];

    $values = [
        ['title' => 'Clarity.', 'text' => 'We believe important financial decisions should be supported by information that is clear and understandable.'],
        ['title' => 'Professionalism.', 'text' => 'Every enquiry deserves care, confidentiality, attention to detail and professional service.'],
        ['title' => 'Practicality.', 'text' => 'We focus on understanding real business needs and helping clients explore practical finance options.'],
        ['title' => 'Responsiveness.', 'text' => 'Good communication matters. We aim to keep clients informed and make the next step clear throughout the process.'],
        ['title' => 'Relationships.', 'text' => 'Our focus isn\'t only on today\'s transaction. We want to build relationships with clients that can continue as their businesses and financial needs evolve.'],
    ];

    $assetChips = ['Cars', 'Utes', 'Vans', 'Trucks', 'Trailers', 'Excavators', 'Loaders', 'Forklifts', 'Medical Equipment', 'Agricultural Machinery', 'Technology', 'Specialised Equipment'];
@endphp

@section('title', 'About CBR Asset Finance | Asset Finance Canberra')
@section('meta_description', 'Learn about CBR Asset Finance and our approach to vehicle, equipment and machinery finance for businesses in Canberra and across Australia.')
@section('canonical', site_url('/about'))

@section('content')
    {{-- 1. Hero --}}
    <section class="af-dark af-about-hero relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true" style="background:
            radial-gradient(circle at 18% 20%, rgba(201,148,69,0.16), transparent 28%),
            linear-gradient(120deg, transparent 40%, rgba(255,255,255,0.03) 41%, transparent 42%);"></div>
        <div class="container-site relative grid gap-10 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-20">
            <div>
                <p class="af-eyebrow">About CBR Asset Finance</p>
                <h1 class="af-about-hero-title mt-5 max-w-xl font-display font-semibold text-white">
                    Finance Built Around Your Ambition.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                    At CBR Asset Finance, we help Australian businesses, professionals and individuals explore finance solutions for the vehicles, equipment and machinery they need to operate, grow and move forward with confidence.
                </p>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-400 md:text-base">
                    Whether you're purchasing a work vehicle, upgrading essential equipment, expanding a commercial fleet or investing in machinery for the next stage of your business, we aim to make the finance journey clear, practical and straightforward.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Talk to Our Team</a>
                    <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Our Services</a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="af-about-photo overflow-hidden rounded-[1.5rem]">
                    <img
                        src="{{ asset('images/cbr-advisory/about/hero-asset.svg') }}"
                        alt="Commercial vehicles, equipment and machinery supported by CBR Asset Finance"
                        class="aspect-[4/5] h-full w-full object-cover"
                        width="900"
                        height="1125"
                        decoding="async"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[color:var(--af-navy)]/80 via-transparent to-transparent" aria-hidden="true"></div>
                    <div class="af-about-float absolute bottom-5 left-5 right-5 max-w-xs sm:right-auto">
                        <span class="mb-3 block h-0.5 w-10 bg-[color:var(--af-copper)]" aria-hidden="true"></span>
                        <p class="text-[0.7rem] font-semibold uppercase tracking-[0.22em] text-[color:var(--af-copper-soft)]">Part of Canberra Financial Group</p>
                        <p class="mt-2 text-sm leading-relaxed text-white/85">Connected expertise.<br>Specialised asset finance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Our Approach --}}
    <section class="af-about-section bg-[#F8F8F6]">
        <div class="container-site">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.4fr] lg:gap-16">
                <div>
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Approach</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">We Look Beyond the Asset.</h2>
                </div>
                <div>
                    <p class="text-lg leading-relaxed text-slate-700 md:text-xl">
                        We believe asset finance shouldn't start with a product. It should start with understanding what you need and why you need it.
                    </p>
                    <p class="mt-5 leading-relaxed text-slate-600">
                        Every business is different. A tradesperson purchasing a new ute has different requirements from a construction company acquiring machinery, a transport business expanding its fleet or a medical practice investing in specialised equipment.
                    </p>
                    <p class="mt-4 leading-relaxed text-slate-600">
                        That's why we take a personalised approach. We begin by understanding the asset, its purpose, your circumstances and your goals. We then help you explore relevant finance options and explain important terms and considerations in straightforward language.
                    </p>
                    <p class="mt-4 leading-relaxed text-slate-600">
                        Our aim is to give you the clarity you need to make an informed finance decision.
                    </p>
                </div>
            </div>

            <div class="mt-14 grid gap-8 border-t border-surface-200 pt-10 md:grid-cols-3 md:gap-0 md:divide-x md:divide-surface-200">
                @foreach ([
                    ['01', 'Understand', 'Your business, the asset and what you want to achieve.'],
                    ['02', 'Explore', 'Relevant finance options based on your circumstances.'],
                    ['03', 'Move Forward', 'With greater clarity around your finance decision.'],
                ] as [$num, $title, $text])
                    <div class="md:px-8 first:md:pl-0 last:md:pr-0">
                        <p class="font-display text-4xl text-[color:var(--af-copper)]">{{ $num }}</p>
                        <h3 class="mt-3 text-xs font-semibold uppercase tracking-[0.22em] text-navy-900">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. CEO / Leadership --}}
    <section class="af-dark af-about-section">
        <div class="container-site grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:gap-16">
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-3 rounded-[1.75rem] border border-[color:var(--af-copper)]/30" aria-hidden="true"></div>
                <div class="af-about-photo relative overflow-hidden rounded-[1.5rem]">
                    <img
                        src="{{ $ceoImage }}"
                        alt="{{ $ceoAlt }}"
                        class="aspect-[4/5] w-full object-cover"
                        width="800"
                        height="1000"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[color:var(--af-navy)] via-[color:var(--af-navy)]/70 to-transparent p-6 pt-20">
                        <p class="font-display text-xl text-white">{{ $ceoName ?: 'Chief Executive Officer' }}</p>
                        <p class="mt-1 text-sm text-[color:var(--af-copper-soft)]">{{ $ceoTitle }}</p>
                        <p class="mt-1 text-xs text-slate-300">CBR Asset Finance</p>
                    </div>
                </div>
            </div>

            <div class="relative max-w-xl">
                <span class="pointer-events-none absolute -right-4 -top-10 font-display text-[9rem] leading-none text-white/[0.04]" aria-hidden="true">“</span>
                <p class="af-eyebrow">Leadership</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Built on Relationships, Not Just Transactions.</h2>

                @if ($ceoName)
                    <p class="mt-6 text-lg font-semibold text-white">{{ $ceoName }}</p>
                    <p class="mt-1 text-sm text-[color:var(--af-copper-soft)]">{{ $ceoTitle }} · CBR Asset Finance</p>
                @else
                    <p class="mt-6 text-sm text-slate-400">CBR Asset Finance · Canberra Financial Group</p>
                @endif

                <blockquote class="af-about-quote mt-8">
                    <p class="font-display text-xl leading-relaxed text-white md:text-2xl">“{{ $ceoQuote }}”</p>
                </blockquote>

                <div class="mt-8 space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                    @if (filled($ceoBio))
                        @foreach (preg_split("/\n\s*\n/", trim($ceoBio)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    @else
                        <p>At CBR Asset Finance, we believe good finance starts with understanding the people and businesses behind every enquiry.</p>
                        <p>Our approach is centred around three principles: clear communication, practical finance solutions and long-term client relationships.</p>
                        <p>We understand that acquiring an important asset can represent much more than another purchase. A new vehicle might allow a business to reach more customers. New machinery may increase capacity. Specialist equipment might enable a business to provide new services.</p>
                        <p>That's why our focus goes beyond the asset itself. We want to understand what you're trying to accomplish and help make the finance process easier to navigate.</p>
                        <p>As part of Canberra Financial Group, our broader vision is to build lasting relationships with clients and support them through different stages of their financial journey.</p>
                    @endif
                </div>

                @if ($ceoName)
                    <div class="mt-8 border-t border-white/10 pt-6">
                        <p class="font-display text-lg text-white">{{ $ceoName }}</p>
                        <p class="mt-1 text-sm text-slate-400">{{ $ceoTitle }} · CBR Asset Finance</p>
                    </div>
                @endif

                <a href="{{ site_route('contact') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Connect With Our Team
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    @if ($teamMembers->isNotEmpty())
        <section class="af-about-section bg-white">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Meet Our Team</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">People Behind the Process.</h2>
                </div>
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($teamMembers as $member)
                        <article class="rounded-[1.25rem] border border-surface-200 bg-[#F8F8F5] p-6">
                            @if ($member->image)
                                <img src="{{ public_upload_url($member->image) }}" alt="{{ $member->name }}" class="aspect-square w-full rounded-[1rem] object-cover" loading="lazy" decoding="async">
                            @else
                                <div class="flex aspect-square items-center justify-center rounded-[1rem] bg-[color:var(--af-navy)] font-display text-3xl text-[color:var(--af-copper-soft)]">{{ $member->initials() }}</div>
                            @endif
                            <h3 class="mt-5 font-display text-2xl text-navy-900">{{ $member->name }}</h3>
                            <p class="mt-1 text-sm font-semibold text-[color:var(--af-copper)]">{{ $member->position }}</p>
                            @if ($member->bio)
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $member->bio }}</p>
                            @endif
                            @if ($member->linkedin_url)
                                <a href="{{ $member->linkedin_url }}" class="mt-4 inline-flex text-sm font-semibold text-navy-900 hover:text-[color:var(--af-copper)]" target="_blank" rel="noopener noreferrer">LinkedIn →</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. What We Finance --}}
    <section class="af-about-section bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">What We Finance</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Assets That Help Businesses Move.</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    From everyday business vehicles to specialised commercial machinery, CBR Asset Finance can assist with enquiries across a broad range of asset types.
                </p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2">
                @foreach ($financeTiles as $tile)
                    <a href="{{ site_route('services.show', ['service' => $tile['slug']]) }}" class="af-about-tile group">
                        <img
                            src="{{ asset('images/cbr-advisory/about/'.$tile['image']) }}"
                            alt=""
                            class="af-about-tile__image"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="af-about-tile__overlay">
                            <h3 class="font-display text-2xl text-white">{{ $tile['title'] }}</h3>
                            <p class="mt-2 max-w-sm text-sm text-slate-200">{{ $tile['copy'] }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition group-hover:gap-3">
                                Explore <span aria-hidden="true">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 border-t border-surface-200 pt-8">
                @foreach ($extraFinance as $item)
                    <a href="{{ site_route('services.show', ['service' => $item['slug']]) }}" class="text-sm font-semibold text-navy-900 transition hover:text-[color:var(--af-copper)]">
                        {{ $item['title'] }} →
                    </a>
                @endforeach
            </div>

            <a href="{{ site_route('services') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                Explore All Finance Solutions
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>

    {{-- 5. Who We Help --}}
    <section id="industries" class="af-about-section bg-[#F4F2EE]">
        <div class="container-site grid gap-12 lg:grid-cols-[0.9fr_1.2fr] lg:gap-16">
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Who We Help</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance Across Australian Industries.</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    Different industries depend on different assets. Our approach is built around understanding those differences rather than treating every finance enquiry the same way.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Whether you're purchasing your first business asset or investing in the next stage of your company's growth, we're here to help make the finance process easier to understand.
                </p>
                <a href="{{ site_route('industries') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                    View all industries
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div>
                @foreach ($industryRows as $index => $row)
                    <a href="{{ site_route('industries') }}" class="af-about-industry group">
                        <div>
                            <div class="flex items-baseline justify-between gap-4">
                                <h3 class="text-lg font-semibold text-navy-900 transition group-hover:translate-x-1 group-hover:text-[color:var(--af-copper)]">{{ $row['title'] }}</h3>
                                <span class="font-display text-sm text-[color:var(--af-copper)]">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">{{ $row['copy'] }}</p>
                        </div>
                        <span class="mt-1 text-[color:var(--af-copper)] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Why CBR Asset Finance --}}
    <section id="why-choose-us" class="af-dark af-about-section scroll-mt-28">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow">Why CBR Asset Finance</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Finance Should Feel Clearer.</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                    Practical finance support without unnecessary complexity — focused on your circumstances, the asset and the decision ahead.
                </p>
            </div>

            <div class="mt-14 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($whyItems as $item)
                    <article class="af-about-why">
                        <p class="font-display text-4xl text-[color:var(--af-copper)]">{{ $item['num'] }}</p>
                        <h3 class="mt-4 text-xl font-semibold text-white">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ site_route('why-choose-us') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Explore Why Choose Us <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 7. How We Work --}}
    <section class="af-about-section bg-white">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Process</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">A Clearer Path to Your Next Asset.</h2>
            </div>

            <ol class="af-about-timeline mt-14">
                @foreach ($processSteps as $step)
                    <li class="af-about-timeline__item">
                        <span class="af-about-timeline__node" aria-hidden="true"></span>
                        <p class="font-display text-2xl text-[color:var(--af-copper)]">{{ $step['step'] }}</p>
                        <h3 class="mt-3 text-base font-semibold text-navy-900">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-12 text-center">
                <a href="{{ site_route('quote') }}" class="btn btn-primary btn-lg">Start Your Finance Enquiry</a>
            </div>
        </div>
    </section>

    {{-- 8. Values --}}
    <section class="af-about-section bg-[#F8F8F6]">
        <div class="container-site grid gap-12 lg:grid-cols-[0.9fr_1.2fr] lg:gap-20">
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Values</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">How We Choose to Work.</h2>
            </div>
            <div>
                @foreach ($values as $value)
                    <div class="af-about-value">
                        <h3 class="font-display text-3xl text-navy-900 md:text-4xl">{{ $value['title'] }}</h3>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. New & Used --}}
    <section class="af-about-section bg-white">
        <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
            <div class="af-about-photo overflow-hidden rounded-[1.5rem]">
                <img
                    src="{{ asset('images/cbr-advisory/about/used-assets.svg') }}"
                    alt=""
                    class="aspect-[5/4] w-full object-cover"
                    loading="lazy"
                    decoding="async"
                >
            </div>
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Flexible Asset Options</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance for New &amp; Used Assets.</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    Asset finance may be available for both new and eligible used assets, depending on factors such as the asset type, age and condition, your circumstances and lender requirements.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Whether you're replacing an existing asset or investing in additional capacity, our team can discuss the finance options that may be relevant to your situation.
                </p>
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($assetChips as $chip)
                        <span class="af-about-chip">{{ $chip }}</span>
                    @endforeach
                </div>
                <a href="{{ site_route('quote') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                    Discuss Your Asset
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 10. Group --}}
    <section class="af-dark af-about-section">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow">Part of Canberra Financial Group</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">One Group. Specialised Expertise.</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                    CBR Asset Finance is part of Canberra Financial Group, bringing specialised asset finance services together with the group's broader financial capabilities. Each business maintains its own specialist focus while sharing a commitment to professional service, clear communication and long-term client relationships.
                </p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <a href="{{ site_url('canberra-account') }}" class="af-about-group-card">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Group brand</p>
                    <h3 class="mt-4 font-display text-2xl text-white">Canberra Accounts</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">Accounting, taxation, bookkeeping and business services designed to help individuals and businesses better understand and manage their finances.</p>
                    <span class="mt-6 inline-flex text-sm font-semibold text-[color:var(--af-copper-soft)]">Explore →</span>
                </a>
                <a href="{{ site_url('cbr-home-loan') }}" class="af-about-group-card">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Group brand</p>
                    <h3 class="mt-4 font-display text-2xl text-white">CBR Home Loan</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">Home lending, refinancing and property finance support for home buyers, property owners and investors.</p>
                    <span class="mt-6 inline-flex text-sm font-semibold text-[color:var(--af-copper-soft)]">Explore →</span>
                </a>
                <div class="af-about-group-card af-about-group-card--current" aria-current="page">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--af-copper-soft)]">Current business</p>
                    <h3 class="mt-4 font-display text-2xl text-white">CBR Asset Finance</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">Finance solutions for vehicles, equipment, machinery and other eligible commercial assets.</p>
                    <span class="mt-6 inline-flex text-sm font-semibold text-[color:var(--af-copper-soft)]">You are here</span>
                </div>
            </div>

            <div class="mt-10 text-center">
                <a href="{{ site_url('main-site') }}" class="btn btn-secondary border-white/20 bg-transparent text-white hover:bg-white/10">Visit Canberra Financial Group</a>
            </div>
        </div>
    </section>

    {{-- Commitment + Final CTA --}}
    <section class="af-about-section bg-[#F8F8F6]">
        <div class="container-site max-w-3xl text-center">
            <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Commitment to You</p>
            <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">More Than Financing an Asset</h2>
            <p class="mt-5 leading-relaxed text-slate-600">
                For us, asset finance isn't simply about completing an application. We want our clients to understand the finance arrangement they're considering, the relevant terms and the responsibilities involved before making a decision.
            </p>
            <p class="mt-4 leading-relaxed text-slate-600">
                That means listening carefully, asking the right questions, communicating clearly and supporting you through each stage of the process. Whether you're acquiring your first work vehicle or investing in equipment for the next stage of your business, our goal is to make the finance journey easier to navigate.
            </p>
        </div>
    </section>

    <section class="af-about-final">
        <div class="container-site relative z-10 py-20 text-center md:py-28">
            <p class="af-eyebrow">Your Next Move</p>
            <h2 class="mx-auto mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">Ready to Finance Your Next Asset?</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                Whether you're purchasing a vehicle, truck, equipment or machinery, talk to CBR Asset Finance about the finance options that may be available for your circumstances. Let's talk about what your business needs next.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ site_route('quote') }}" class="btn btn-primary btn-lg">Get a Finance Quote</a>
                <a href="{{ site_route('contact') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Speak With Our Team
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endsection
