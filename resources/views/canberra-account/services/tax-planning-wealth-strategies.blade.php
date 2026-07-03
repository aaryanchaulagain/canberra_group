@extends('layouts.canberra-account')

@section('meta_title', 'Tax Planning & Wealth Strategies | Canberra Accountants')
@section('meta_description', 'Maximising Wealth Through Strategic Tax Planning')
@section('canonical', site_url('/services/tax-planning-wealth-strategies'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Tax Planning &amp; Wealth Strategies</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Maximising Wealth Through Strategic Tax Planning</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Effective tax planning is about more than simply meeting compliance obligations—it is about creating opportunities to grow, protect, and preserve your wealth. With the right strategies in place, individuals, families, and businesses can improve tax efficiency while working towards their long-term financial goals.</p>
            <p>Our Tax Planning &amp; Wealth Strategies services provide proactive, tailored advice designed to minimise tax liabilities, optimise financial outcomes, and support sustainable wealth creation.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Tax Planning &amp; Advisory</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We provide strategic tax advice to help you make informed financial decisions, including:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Tax-effective business structures', 'Income tax planning', 'Capital Gains Tax (CGT) planning', 'Investment tax strategies', 'Year-end tax planning', 'Tax compliance support'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Wealth Creation Strategies</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Our advisors help you develop practical strategies to grow and preserve wealth through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Investment planning support', 'Wealth accumulation strategies', 'Financial goal planning', 'Long-term growth strategies', 'Asset ownership reviews'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Business Tax Strategies</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We assist business owners with:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Tax minimisation strategies', 'Profit distribution planning', 'Cash flow and tax forecasting', 'Business succession planning', 'Growth-focused tax solutions'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">Retirement &amp; Superannuation Planning</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Prepare for the future with confidence through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Retirement planning strategies', 'Superannuation contribution planning', 'Tax-effective retirement income strategies', 'Wealth preservation planning'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">Family Wealth &amp; Succession Planning</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We help families protect and transfer wealth efficiently through:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Family trust strategies', 'Wealth transfer planning', 'Estate planning support', 'Succession planning', 'Asset protection strategies'] as $item)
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
                ['Proactive Tax Advice', 'We identify opportunities throughout the year to help reduce tax liabilities and improve financial outcomes.'],
                ['Tailored Wealth Strategies', 'Every client has unique goals. Our advice is customised to your financial circumstances and long-term objectives.'],
                ['Long-Term Partnership', 'We focus on creating sustainable strategies that support wealth growth, protection, and future financial security.'],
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
            <h2 class="font-serif text-3xl text-navy-900 mb-8 text-center">Benefits of Effective Tax Planning</h2>
            <ul class="grid sm:grid-cols-2 gap-4">
                @foreach (['Improved tax efficiency', 'Greater wealth accumulation opportunities', 'Better cash flow management', 'Reduced financial risk', 'Enhanced retirement readiness', 'Long-term asset and wealth protection'] as $benefit)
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
        <h2 class="font-serif text-3xl text-navy-900">Build, Grow &amp; Protect Your Wealth</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">Whether you are an individual, investor, business owner, or family seeking to secure your financial future, our experienced advisors can help you develop strategies that support lasting success. Contact us today to discover how strategic tax planning and wealth management can help you achieve your financial goals.</p>
        <a href="{{ site_url('/contact#consultation-form') }}" class="inline-flex items-center mt-8 px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition">
            Contact Us Today
        </a>
    </section>
@endsection
