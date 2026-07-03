@extends('layouts.canberra-account')

@section('meta_title', 'Accounting & Financial Reporting | Canberra Accountants')
@section('meta_description', 'Accurate Financial Information for Better Business Decisions')
@section('canonical', site_url('/services/accounting-financial-reporting'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Accounting &amp; Financial Reporting</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Accurate Financial Information for Better Business Decisions</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Effective accounting and financial reporting are essential for managing a successful business. Timely and accurate financial information helps business owners understand performance, meet compliance requirements, and make informed decisions.</p>
            <p>Our Accounting &amp; Financial Reporting services provide reliable financial records, meaningful insights, and professional support to help your business stay on track and achieve its goals.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Bookkeeping &amp; Accounting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We help maintain accurate and up-to-date financial records through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['General bookkeeping services', 'Accounts payable and receivable management', 'Bank reconciliations', 'Payroll support', 'Financial record maintenance'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Financial Statements Preparation</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Our team prepares professional financial reports, including:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Profit & Loss Statements', 'Balance Sheets', 'Cash Flow Statements', 'Management Reports', 'Year-End Financial Statements'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Management Reporting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Regular reporting helps you monitor business performance and identify opportunities for improvement. We provide:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Monthly and quarterly reporting', 'Budget vs actual analysis', 'KPI reporting', 'Business performance insights', 'Financial trend analysis'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Budgeting &amp; Forecasting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Plan for the future with confidence through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Annual budgeting', 'Cash flow forecasting', 'Financial projections', 'Business planning support', 'Performance monitoring'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">Compliance &amp; Reporting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We ensure your financial reporting meets regulatory and compliance requirements, helping reduce risk and maintain transparency.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-navy-900 mb-8">Why Choose Us?</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ([
                ['Accurate & Reliable Reporting', 'We provide clear and accurate financial information you can trust.'],
                ['Business-Focused Insights', 'Beyond compliance, we help you understand what your numbers mean and how they impact your business.'],
                ['Timely Support', 'Our team delivers reporting and advice when you need it, helping you make confident business decisions.'],
            ] as [$title, $text])
                <div class="p-6 rounded-xl border border-slate-200 bg-white">
                    <h3 class="font-semibold text-navy-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8 text-center">Industries We Support</h2>
            <div class="flex flex-wrap justify-center gap-3 max-w-4xl mx-auto">
                @foreach (['Professional Services', 'Construction & Trades', 'Retail & E-commerce', 'Healthcare', 'Real Estate', 'Technology & Startups', 'Hospitality', 'Manufacturing'] as $industry)
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-navy-800 border border-slate-200 shadow-sm">{{ $industry }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-serif text-3xl text-navy-900">Stay Informed. Stay Compliant. Grow with Confidence.</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">Whether you need ongoing accounting support, financial reporting, or strategic financial insights, our experienced team is here to help your business succeed. Contact us today to learn how our Accounting &amp; Financial Reporting services can support your business.</p>
        <a href="{{ site_url('/contact#consultation-form') }}" class="inline-flex items-center mt-8 px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition">
            Contact Us Today
        </a>
    </section>
@endsection
