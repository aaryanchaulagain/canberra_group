@extends('layouts.canberra-account')

@section('content')
    <section class="relative min-h-[85vh] flex items-center bg-navy-950 overflow-hidden">
        <div class="absolute inset-0 z-0 pointer-events-none bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 opacity-95"></div>
        <div class="absolute inset-0 z-0 pointer-events-none bg-[url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1920&q=80')] bg-cover bg-center opacity-20"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32" data-animate>
            <p class="text-gold-400 font-medium tracking-widest uppercase text-sm mb-6">Australian Accounting Excellence</p>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white leading-tight max-w-3xl">Strategic Accounting &amp; Tax Advisory for Growing Businesses</h1>
            <p class="mt-6 text-lg text-slate-300 max-w-2xl leading-relaxed">Canberra Accountants delivers trusted taxation, SMSF, business advisory and wealth strategies — with offices across ACT, NSW, Tasmania and South Australia.</p>
            <div class="mt-10 flex flex-wrap gap-4 relative z-10">
                <a href="{{ site_url('/contact#consultation-form') }}" class="relative z-10 inline-flex items-center px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded hover:bg-gold-400 transition cursor-pointer">Book Consultation</a>
                <a href="{{ site_url('/tax-return-form') }}" class="relative z-10 inline-flex items-center px-8 py-3.5 border border-white/30 text-white font-semibold rounded hover:bg-white/10 transition cursor-pointer">Tax Return Form</a>
                <a href="{{ site_url('/business-form') }}" class="relative z-10 inline-flex items-center px-8 py-3.5 border border-white/30 text-white font-semibold rounded hover:bg-white/10 transition cursor-pointer">Business Form</a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="font-serif text-3xl lg:text-4xl text-navy-900">Why Choose Canberra Accountants</h2>
                <p class="mt-4 text-slate-600">We combine technical excellence with personalised service to protect and grow your wealth.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
                    <div class="w-12 h-12 rounded-lg bg-gold-500/10 flex items-center justify-center text-gold-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-navy-900">Expert Advisory</h3>
                    <p class="mt-3 text-slate-600 text-sm leading-relaxed">Qualified accountants and tax agents with deep Australian regulatory knowledge.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
                    <div class="w-12 h-12 rounded-lg bg-gold-500/10 flex items-center justify-center text-gold-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-navy-900">Nationwide Reach</h3>
                    <p class="mt-3 text-slate-600 text-sm leading-relaxed">Offices in Canberra, Sydney, Hobart and Adelaide serving clients Australia-wide.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
                    <div class="w-12 h-12 rounded-lg bg-gold-500/10 flex items-center justify-center text-gold-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-navy-900">Trusted Partner</h3>
                    <p class="mt-3 text-slate-600 text-sm leading-relaxed">Long-term relationships built on integrity, transparency and results.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12">
                <div>
                    <h2 class="font-serif text-3xl lg:text-4xl text-navy-900">Our Services</h2>
                    <p class="mt-3 text-slate-600">Comprehensive financial solutions for individuals and businesses.</p>
                </div>
                <a href="{{ site_url('/services') }}" class="mt-4 md:mt-0 text-gold-600 font-semibold hover:text-gold-500">View all services →</a>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="{{ site_url('/services/taxation-advisory-compliance') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Taxation Advisory &amp; Compliance</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Expert tax compliance and strategic advisory for individuals and businesses.</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
                <a href="{{ site_url('/services/self-managed-super-funds-smsf') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Self-Managed Super Funds (SMSF)</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Greater Control. Strategic Retirement Planning.</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
                <a href="{{ site_url('/services/business-advisory-growth-strategy') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Business Advisory &amp; Growth Advisory</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Helping Your Business Grow with Confidence</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
                <a href="{{ site_url('/services/accounting-financial-reporting') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Accounting &amp; Financial Reporting</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Accurate Financial Information for Better Business Decisions</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
                <a href="{{ site_url('/services/business-structuring-asset-protection') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Business Structuring &amp; Asset Protection</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Building the Right Structure for Long-Term Success</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
                <a href="{{ site_url('/services/tax-planning-wealth-strategies') }}" class="group p-6 rounded-xl border border-slate-200 hover:border-gold-500/50 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition">Tax Planning &amp; Wealth Strategies</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">Maximising Wealth Through Strategic Tax Planning</p>
                    <span class="inline-block mt-4 text-sm font-medium text-gold-600">Learn more →</span>
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 text-center mb-12">Our Companies</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($companies as $company)
                    <x-canberra-account.company-card :company="$company" variant="home" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-24" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
                <div>
                    <h2 class="font-serif text-3xl text-navy-900">Latest articles</h2>
                    <p class="mt-2 text-slate-600">Short reads on tax, accounting and business.</p>
                </div>
                <a href="{{ site_url('/insights') }}" class="text-sm font-semibold text-gold-600 hover:text-gold-500 shrink-0">View all articles →</a>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach ($articles as $article)
                    <x-canberra-account.insight-card :article="$article" variant="home" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-24 bg-navy-950 text-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-center mb-12">Meet Our Team</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($teamMembers as $member)
                    <x-canberra-account.team-card :member="$member" variant="home" />
                @endforeach
            </div>
            <div class="text-center mt-10">
                <a href="{{ site_url('/team') }}" class="text-gold-400 font-semibold hover:text-gold-300">View full team →</a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 text-center mb-12">Client Testimonials</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <blockquote class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
                    <p class="text-slate-600 italic">"Canberra Accountants transformed our tax strategy and provided exceptional advisory support during our expansion."</p>
                    <footer class="mt-6">
                        <p class="font-semibold text-navy-900">Michael Roberts</p>
                        <p class="text-sm text-slate-500">CEO, Roberts Holdings</p>
                    </footer>
                </blockquote>
            </div>
        </div>
    </section>

    <section class="py-20 bg-navy-900" data-animate>
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="font-serif text-3xl text-white">Ready to Elevate Your Financial Strategy?</h2>
            <p class="mt-4 text-slate-300">Schedule a confidential consultation with our advisory team today.</p>
            <a href="{{ site_url('/contact#consultation-form') }}" class="relative z-10 inline-flex items-center mt-8 px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded hover:bg-gold-400 transition cursor-pointer">Get Started</a>
        </div>
    </section>
@endsection
