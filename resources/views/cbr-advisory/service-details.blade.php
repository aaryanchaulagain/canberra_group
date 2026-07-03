@extends('layouts.master')

@php
    $serviceGuides = [
        'business-advisory' => [
            'benefits' => ['Clearer decisions based on real numbers', 'Better visibility over performance and risks', 'Practical planning for growth and change'],
            'suitable' => ['Business owners who want regular strategic support', 'Growing businesses needing clearer priorities', 'Owners planning change, investment or succession'],
            'helps' => ['Business reviews and action plans', 'Profitability and cost review', 'Owner decision support and accountability'],
        ],
        'tax-advisory' => [
            'benefits' => ['More proactive tax planning', 'Better awareness of key obligations', 'Clearer timing around tax decisions'],
            'suitable' => ['Growing businesses', 'Business owners with changing structures', 'Owners planning investments, sale or succession'],
            'helps' => ['Tax planning discussions', 'Business tax considerations', 'ATO obligation review and planning'],
        ],
        'virtual-cfo-services' => [
            'benefits' => ['Senior finance support without hiring full-time', 'Better reporting for leadership decisions', 'More structure around budgets and forecasts'],
            'suitable' => ['Established businesses', 'Businesses without an internal CFO', 'Owners needing board or management reporting'],
            'helps' => ['Monthly reporting', 'Budgeting and forecasting', 'Finance meeting preparation'],
        ],
        'cash-flow-planning' => [
            'benefits' => ['Improved cash visibility', 'Earlier warning of pressure points', 'Better planning for tax, wages and supplier payments'],
            'suitable' => ['Businesses with seasonal cash flow', 'Growing teams', 'Owners planning equipment, hiring or expansion'],
            'helps' => ['Cash flow forecasts', 'Working capital review', 'Scenario planning'],
        ],
        'business-structuring' => [
            'benefits' => ['Clearer ownership and operating structure', 'Better planning for growth and risk', 'Improved understanding of tax and compliance implications'],
            'suitable' => ['Startups', 'Growing businesses', 'Owners reviewing trusts, companies or group structures'],
            'helps' => ['Structure reviews', 'Entity setup guidance', 'Coordination with legal and tax advisers where required'],
        ],
        'startup-advisory' => [
            'benefits' => ['Stronger foundations from day one', 'Clearer setup and compliance steps', 'Practical guidance around pricing, cash flow and structure'],
            'suitable' => ['New business owners', 'Founders moving from idea to launch', 'Side businesses becoming full-time operations'],
            'helps' => ['Startup checklists', 'ABN, GST and structure considerations', 'Forecasting and early reporting'],
        ],
        'growth-strategy' => [
            'benefits' => ['Clear growth priorities', 'Better planning for people, systems and funding', 'Reduced guesswork around expansion decisions'],
            'suitable' => ['Businesses ready to scale', 'Owners reviewing new locations or services', 'Teams needing measurable goals'],
            'helps' => ['Growth planning', 'KPI selection', 'Scenario and capacity planning'],
        ],
        'management-reporting' => [
            'benefits' => ['Reports that are easier to understand', 'Better tracking of KPIs', 'More useful monthly business conversations'],
            'suitable' => ['Owners who want clearer numbers', 'Management teams needing regular reporting', 'Businesses preparing for finance or sale'],
            'helps' => ['Management reports', 'Dashboard design', 'Monthly performance commentary'],
        ],
        'ato-compliance-support' => [
            'benefits' => ['Clearer compliance calendar', 'Better preparation for ATO obligations', 'Reduced last-minute stress'],
            'suitable' => ['Businesses with BAS, GST or PAYG obligations', 'Owners catching up on compliance', 'Growing teams with payroll obligations'],
            'helps' => ['ATO correspondence support', 'Compliance planning', 'BAS and reporting coordination'],
        ],
        'business-purchase-sale-advisory' => [
            'benefits' => ['Better visibility before buying or selling', 'Clearer understanding of financial performance', 'More organised preparation for due diligence'],
            'suitable' => ['Owners considering a sale', 'Buyers reviewing a business', 'Businesses preparing for succession'],
            'helps' => ['Financial review', 'Due diligence support', 'Sale preparation and reporting readiness'],
        ],
    ];

    $guide = $serviceGuides[$service->slug] ?? [
        'benefits' => ['Clearer numbers', 'Practical advice', 'Better planning'],
        'suitable' => ['Business owners', 'Growing teams', 'Established businesses'],
        'helps' => ['Business review', 'Planning support', 'Reporting guidance'],
    ];
@endphp

@section('title', $service->title)
@section('meta_description', $service->short_description)
@section('canonical', site_url('/services/'.$service->slug))

@section('content')
    <x-ui.page-hero
        :title="$service->title"
        :description="$service->short_description"
        :breadcrumbs="[__('Home') => site_route('home'), __('Services') => site_route('services'), $service->title => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                <aside class="card-premium h-fit">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-gold-500/10 text-gold-600">
                        <x-ui.icon :name="$service->icon ?? 'briefcase'" />
                    </div>
                    <h2 class="text-2xl font-semibold text-navy-900">{{ $service->title }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $service->full_description }}</p>
                    <a href="{{ site_route('contact') }}" class="btn btn-primary mt-6 w-full">Book a Consultation</a>
                </aside>

                <div class="space-y-10">
                    <section>
                        <h2 class="font-display text-3xl font-semibold text-navy-900">Key benefits</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-3">
                            @foreach ($guide['benefits'] as $benefit)
                                <div class="rounded-2xl border border-surface-200 bg-surface-50 p-5 text-sm font-semibold text-navy-900">{{ $benefit }}</div>
                            @endforeach
                        </div>
                    </section>

                    <section class="grid gap-8 md:grid-cols-2">
                        <div>
                            <h2 class="font-display text-2xl font-semibold text-navy-900">Who it is suitable for</h2>
                            <ul class="mt-5 space-y-3 text-sm text-slate-600">
                                @foreach ($guide['suitable'] as $item)
                                    <li class="flex gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-gold-500"></span><span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h2 class="font-display text-2xl font-semibold text-navy-900">What we help with</h2>
                            <ul class="mt-5 space-y-3 text-sm text-slate-600">
                                @foreach ($guide['helps'] as $item)
                                    <li class="flex gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-gold-500"></span><span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>

    @if ($relatedServices->isNotEmpty())
        <section class="section-padding bg-surface-50">
            <div class="container-site">
                <x-ui.section-heading eyebrow="Related Services" title="You may also need" />
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedServices as $related)
                        <a href="{{ site_route('services.show', ['service' => $related->slug]) }}" class="card-premium block h-full">
                            <h3 class="text-lg font-semibold text-navy-900">{{ $related->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $related->short_description }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
