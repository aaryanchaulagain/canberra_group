@extends('layouts.canberra-account')

@section('meta_title', 'Self-Managed Super Funds (SMSF) | Canberra Accountants')
@section('meta_description', 'Greater Control. Strategic Retirement Planning.')
@section('canonical', site_url('/services/self-managed-super-funds-smsf'))

@section('content')
    <section class="relative py-24 bg-navy-950 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl lg:text-5xl">Self-Managed Super Funds (SMSF)</h1>
            <p class="mt-4 text-slate-300 max-w-2xl">Greater Control. Strategic Retirement Planning.</p>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Self-Managed Super Funds provide flexibility and control over retirement investments but require careful governance and compliance management.</p>
            <p>Our SMSF specialists provide end-to-end support across the entire SMSF lifecycle.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-navy-900 mb-8">Our SMSF Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">SMSF Establishment</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We assist with:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['SMSF structure establishment', 'Trustee arrangements', 'Trust deed preparation', 'ABN and TFN registrations', 'Investment strategy considerations'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">SMSF Administration</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Our administration solutions include:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Annual financial statements', 'Member reporting', 'Contribution monitoring', 'Pension administration', 'Regulatory compliance management'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">SMSF Taxation</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Specialist support regarding:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Annual SMSF tax returns', 'Contribution cap monitoring', 'Pension tax management', 'Transfer balance cap considerations'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="font-semibold text-navy-900 text-lg">SMSF Compliance &amp; Audit Coordination</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">We coordinate:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Independent audit requirements', 'Compliance documentation', 'Annual reporting obligations'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-1">
                    <h3 class="font-semibold text-navy-900 text-lg">SMSF Strategic Advisory</h3>
                    <p class="mt-2 text-slate-600 text-sm leading-relaxed">Advice regarding:</p>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                        @foreach (['Retirement planning strategies', 'Contribution optimisation', 'Wealth preservation considerations', 'Long-term investment planning'] as $item)
                            <li class="flex gap-2"><span class="text-gold-500 shrink-0">•</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-navy-900 mb-8">Our Process</h2>
        <ol class="space-y-6">
            @foreach ([
                ['Establishment', 'Set up your fund structure correctly from day one.'],
                ['Ongoing Administration', 'Annual accounts, tax returns, member reporting and compliance.'],
                ['Strategic Review', 'Ongoing advisory to optimise contributions, pensions and investment strategy.'],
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

    <section class="py-16 text-center">
        <a href="{{ site_url('/contact#consultation-form') }}" class="relative z-10 inline-flex items-center px-8 py-3.5 bg-gold-500 text-navy-950 font-semibold rounded-lg hover:bg-gold-400 transition cursor-pointer">
            Book a Consultation
        </a>
    </section>
@endsection
