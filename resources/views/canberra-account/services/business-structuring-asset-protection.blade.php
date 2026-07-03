@extends('layouts.canberra-account')

@section('meta_title', 'Business Structuring & Asset Protection | Canberra Accountants')
@section('meta_description', 'Building the Right Structure for Long-Term Success')
@section('canonical', site_url('/services/business-structuring-asset-protection'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Business Structuring &amp; Asset Protection</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Building the Right Structure for Long-Term Success</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Choosing the right business structure is one of the most important decisions for any business owner. An effective structure can improve tax efficiency, support growth, protect personal assets, and reduce future risks.</p>
            <p>Our Business Structuring &amp; Asset Protection services help individuals, families, and businesses establish structures that align with their financial goals while safeguarding valuable assets.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Business Structure Advice</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We help determine the most suitable structure for your business, including:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Sole Trader', 'Partnership', 'Company', 'Trust', 'Family Trust', 'Joint Venture Structures'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">Our recommendations are tailored to your business objectives, growth plans, and compliance requirements.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Asset Protection Strategies</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Protecting your wealth is essential for long-term financial security. We provide advice on:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Personal asset protection', 'Business asset protection', 'Family wealth protection', 'Risk management strategies', 'Ownership structure reviews'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Business Restructuring</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">As businesses grow, their structure may need to evolve. We assist with:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Business restructuring', 'Entity reorganization', 'Ownership changes', 'Expansion planning', 'Succession planning'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Tax-Efficient Structuring</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We help businesses implement structures that support:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Tax efficiency', 'Profit distribution planning', 'Investment planning', 'Wealth accumulation strategies', 'Long-term financial growth'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">Succession &amp; Estate Planning Support</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We work with business owners to develop strategies that facilitate smooth ownership transitions and protect business continuity for future generations.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-navy-900 mb-8">Why Choose Us?</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ([
                ['Strategic Advice', 'We take a long-term approach, ensuring your structure supports both current operations and future growth.'],
                ['Risk Reduction', 'Our asset protection strategies help reduce exposure to financial and legal risks.'],
                ['Tailored Solutions', 'Every business and family situation is unique. We provide customized recommendations based on your specific needs and objectives.'],
            ] as [$title, $text])
                <div class="p-6 rounded-xl border border-slate-200 bg-white">
                    <h3 class="font-semibold text-navy-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8 text-center">Benefits of Proper Structuring</h2>
            <ul class="grid sm:grid-cols-2 gap-4">
                @foreach (['Improved asset protection', 'Greater tax efficiency', 'Reduced business risk', 'Enhanced flexibility for growth', 'Better succession planning', 'Stronger long-term financial security'] as $benefit)
                    <li class="flex gap-3 items-start bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                        <span class="text-gold-500 shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-sm text-navy-900 font-medium">{{ $benefit }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="py-16 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-serif text-3xl text-navy-900">Protect Your Business and Your Future</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">Whether you are starting a new business, restructuring an existing entity, or looking to safeguard your assets, our experienced advisors can help you create a structure that supports growth while protecting what matters most. Contact us today to discuss your Business Structuring &amp; Asset Protection needs.</p>
        <a href="{{ site_url('/contact#consultation-form') }}" class="inline-flex items-center mt-8 px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition">
            Contact Us Today
        </a>
    </section>
@endsection
