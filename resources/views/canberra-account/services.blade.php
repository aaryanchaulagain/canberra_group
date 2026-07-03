@extends('layouts.canberra-account')

@section('meta_title', 'Our Services | Canberra Accountants')
@section('meta_description', 'Comprehensive accounting, taxation, SMSF, and business advisory services tailored for Australian businesses and individuals.')
@section('canonical', site_url('/services'))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <h1 class="font-serif text-4xl text-white">Our Services</h1>
        <p class="mt-4 text-slate-300 max-w-2xl mx-auto">Expert accounting, taxation and advisory solutions tailored to your needs.</p>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-8">
        <a href="{{ site_url('/services/taxation-advisory-compliance') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Taxation Advisory &amp; Compliance</h2>
            <p class="mt-3 text-slate-600">Expert tax compliance and strategic advisory for individuals and businesses.</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
        <a href="{{ site_url('/services/self-managed-super-funds-smsf') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Self-Managed Super Funds (SMSF)</h2>
            <p class="mt-3 text-slate-600">Greater Control. Strategic Retirement Planning.</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
        <a href="{{ site_url('/services/business-advisory-growth-strategy') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Business Advisory &amp; Growth Advisory</h2>
            <p class="mt-3 text-slate-600">Helping Your Business Grow with Confidence</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
        <a href="{{ site_url('/services/accounting-financial-reporting') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Accounting &amp; Financial Reporting</h2>
            <p class="mt-3 text-slate-600">Accurate Financial Information for Better Business Decisions</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
        <a href="{{ site_url('/services/business-structuring-asset-protection') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Business Structuring &amp; Asset Protection</h2>
            <p class="mt-3 text-slate-600">Building the Right Structure for Long-Term Success</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
        <a href="{{ site_url('/services/tax-planning-wealth-strategies') }}" class="p-8 rounded-xl border border-slate-200 hover:shadow-lg transition group" data-animate>
            <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">Tax Planning &amp; Wealth Strategies</h2>
            <p class="mt-3 text-slate-600">Maximising Wealth Through Strategic Tax Planning</p>
            <span class="inline-block mt-4 text-gold-600 font-medium">Explore service →</span>
        </a>
    </section>
@endsection
