@extends('layouts.canberra-account')

@section('meta_title', 'Business Advisory & Growth Advisory | Canberra Accountants')
@section('meta_description', 'Helping Your Business Grow with Confidence')
@section('canonical', site_url('/services/business-advisory-growth-strategy'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Business Advisory &amp; Growth Advisory</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Helping Your Business Grow with Confidence</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Successful businesses require more than day-to-day management. They need clear financial insight, strategic planning, and expert guidance to achieve sustainable growth.</p>
            <p>Our Business Advisory &amp; Growth Advisory services help business owners improve performance, increase profitability, manage risks, and identify new opportunities. We work closely with businesses at every stage, providing practical advice tailored to their goals.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Strategic Business Planning</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We help businesses develop clear growth strategies through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Business planning and goal setting', 'Performance monitoring', 'KPI development', 'Growth and expansion strategies'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Financial Performance &amp; Cash Flow</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Gain a better understanding of your business finances with:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Financial analysis and reporting', 'Budgeting and forecasting', 'Cash flow management', 'Profitability improvement strategies'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Business Structure &amp; Risk Management</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We provide guidance on:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Business structure reviews', 'Asset protection strategies', 'Risk assessments', 'Succession and continuity planning'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Growth Advisory</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Our advisors help businesses:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Identify growth opportunities', 'Improve operational efficiency', 'Expand into new markets', 'Develop scalable business models'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">Funding &amp; Business Transactions</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We assist with:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Business financing and loan support', 'Capital raising strategies', 'Business valuations', 'Business acquisition and sale advisory'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-navy-900 mb-8">Why Choose Us?</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ([
                ['Experienced Professionals', 'Our team combines financial, taxation, and business expertise to deliver practical solutions.'],
                ['Tailored Advice', 'Every business is different. We provide strategies designed around your specific goals and challenges.'],
                ['Proactive Support', 'We focus on future growth, helping businesses make informed decisions and seize new opportunities.'],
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
            <h2 class="font-serif text-3xl text-navy-900 mb-8 text-center">Industries We Serve</h2>
            <div class="flex flex-wrap justify-center gap-3 max-w-4xl mx-auto">
                @foreach (['Professional Services', 'Construction & Trades', 'Retail & E-commerce', 'Healthcare', 'Real Estate', 'Technology & Startups', 'Hospitality', 'Manufacturing'] as $industry)
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-navy-800 border border-slate-200 shadow-sm">{{ $industry }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-serif text-3xl text-navy-900">Let's Build Your Business Success</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">Whether you're starting a business, improving profitability, expanding operations, or planning for the future, our Business Advisory &amp; Growth Advisory team can help you achieve your goals. Contact us today to discuss how we can support your business growth and long-term success.</p>
        <a href="{{ site_url('/contact#consultation-form') }}" class="inline-flex items-center mt-8 px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition">
            Contact Us Today
        </a>
    </section>
@endsection
