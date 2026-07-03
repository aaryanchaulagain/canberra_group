@extends('layouts.canberra-account')

@section('meta_title', 'Taxation Advisory & Compliance | Canberra Accountants')
@section('meta_description', 'Expert tax compliance and strategic advisory for individuals and businesses.')
@section('canonical', site_url('/services/taxation-advisory-compliance'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Taxation Advisory &amp; Compliance</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Expert tax compliance and strategic advisory for individuals and businesses.</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Our taxation team ensures full ATO compliance while identifying legitimate opportunities to minimise tax liabilities through strategic planning.</p>
            <p>We work with individuals, investors, and business owners to navigate Australia's tax system with confidence — from annual returns to complex capital gains and cross-border matters.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-3">Individual Taxation</h2>
            <p class="text-slate-600 mb-8 max-w-3xl">Our advisers assist clients across:</p>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Individual Tax Returns</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Comprehensive preparation and lodgement services designed to ensure compliance while identifying legitimate opportunities to maximise outcomes.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Property Investment Taxation</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Strategic advice regarding:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Rental property deductions', 'Depreciation considerations', 'Capital gains implications', 'Investment structuring strategies'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Capital Gains Tax Planning</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Specialist guidance regarding:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Property transactions', 'Investment asset disposals', 'CGT concessions', 'Long-term tax planning considerations'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Cryptocurrency Tax Reporting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Support managing increasingly complex digital asset taxation obligations.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">Foreign Income Reporting</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Cross-border taxation guidance and reporting obligations.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Process</h2>
        <ol class="space-y-6">
            @foreach ([
                ['Assessment', 'Review your current tax position and obligations.'],
                ['Strategy', 'Develop a tailored compliance and planning approach.'],
                ['Implementation', 'Execute and lodge with ongoing support.'],
            ] as $index => [$title, $text])
                <li class="flex gap-4">
                    <span class="w-10 h-10 rounded-full bg-gold-500 text-navy-950 flex items-center justify-center font-bold shrink-0">{{ $index + 1 }}</span>
                    <div>
                        <h3 class="font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="text-slate-600 text-sm mt-1">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="py-16 bg-slate-50" x-data="{ open: null }">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8 text-center">Frequently Asked Questions</h2>
            <div class="mb-4 bg-white rounded-lg border border-slate-200">
                <button type="button" @click="open = open === 0 ? null : 0" class="w-full px-6 py-4 text-left font-semibold text-navy-900 flex justify-between items-center gap-4">
                    Who needs tax advisory services?
                    <span x-text="open === 0 ? '−' : '+'" class="text-gold-600 shrink-0"></span>
                </button>
                <div x-show="open === 0" x-transition x-cloak class="px-6 pb-4 text-slate-600 text-sm">
                    Individuals, sole traders, companies and trusts with Australian tax obligations.
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 text-center">
        <a href="{{ site_url('/contact#consultation-form') }}" class="relative z-10 inline-flex items-center px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition cursor-pointer">
            Book a Consultation
        </a>
    </section>
@endsection
