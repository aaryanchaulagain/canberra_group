@extends('layouts.canberra-account')

@section('meta_title', 'Contact Us | Canberra Accountants')
@section('meta_description', 'Get in touch with Canberra Accountants. Offices in ACT, NSW, Tasmania and South Australia.')
@section('canonical', site_url('/contact'))

@section('content')
    <section class="bg-navy-950 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center mb-6">
                <x-canberra-account.site-logo variant="hero" :link="true" />
            </div>
            <h1 class="font-serif text-4xl text-white">Contact Us</h1>
            <p class="mt-4 text-slate-300 max-w-2xl mx-auto">We'd love to hear from you. Reach out to any of our offices nationwide.</p>
        </div>
    </section>

    <section class="py-16 lg:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.flash-messages />

            <div class="ca-contact-quick mb-10">
                <span class="text-slate-500">Quick contact:</span>
                <a href="tel:0261906075">(02) 6190 6075</a>
                <span class="text-slate-300" aria-hidden="true">|</span>
                <a href="mailto:info@canberraaccountants.com.au">info@canberraaccountants.com.au</a>
            </div>

            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start">
                <div class="ca-contact-form-card" id="consultation-form">
                    <div class="ca-contact-form-card__accent"></div>
                    <div class="mb-8">
                        <h2 class="font-serif text-2xl sm:text-3xl text-navy-900">Book a Consultation</h2>
                        <p class="ca-contact-form-card__intro mt-3">Tell us about your needs and our team will be in touch. You will receive a confirmation email once we have reviewed your request.</p>
                    </div>

                    <form action="{{ site_route('contact.store') }}" method="POST" class="space-y-5 scroll-mt-28">
                        @csrf
                        <input type="hidden" name="form_type" value="contact">
                        <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                            <label for="hp_check">Leave blank</label>
                            <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="name" class="form-label">Name <span class="text-gold-600">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="Your full name"
                                class="form-input @error('name') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                            >
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label for="email" class="form-label">Email <span class="text-gold-600">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="you@example.com"
                                    class="form-input @error('email') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                                >
                                @error('email')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="phone" class="form-label">Phone</label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel"
                                    placeholder="(02) 0000 0000"
                                    class="form-input @error('phone') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                                >
                                @error('phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="company" class="form-label">Company</label>
                            <input
                                type="text"
                                id="company"
                                name="company"
                                value="{{ old('company') }}"
                                autocomplete="organization"
                                placeholder="Your business name (optional)"
                                class="form-input @error('company') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                            >
                            @error('company')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="service_interested" class="form-label">Service Interested In</label>
                            <select
                                id="service_interested"
                                name="service_interested"
                                class="form-select @error('service_interested') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                            >
                                <option value="">Select a service</option>
                                <option value="Accounting &amp; Financial Reporting" @selected(old('service_interested') === 'Accounting & Financial Reporting')>Accounting &amp; Financial Reporting</option>
                                <option value="Business Advisory &amp; Growth Advisory" @selected(old('service_interested') === 'Business Advisory & Growth Advisory')>Business Advisory &amp; Growth Advisory</option>
                                <option value="Business Structuring &amp; Asset Protection" @selected(old('service_interested') === 'Business Structuring & Asset Protection')>Business Structuring &amp; Asset Protection</option>
                                <option value="Self-Managed Super Funds (SMSF)" @selected(old('service_interested') === 'Self-Managed Super Funds (SMSF)')>Self-Managed Super Funds (SMSF)</option>
                                <option value="Tax Planning &amp; Wealth Strategies" @selected(old('service_interested') === 'Tax Planning & Wealth Strategies')>Tax Planning &amp; Wealth Strategies</option>
                                <option value="Taxation Advisory &amp; Compliance" @selected(old('service_interested') === 'Taxation Advisory & Compliance')>Taxation Advisory &amp; Compliance</option>
                            </select>
                            @error('service_interested')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="form-label">Message <span class="text-gold-600">*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                placeholder="How can we help you?"
                                class="form-textarea @error('message') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto">
                                Book Consultation
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <div>
                    <h2 class="font-serif text-2xl sm:text-3xl text-navy-900 mb-2">Office Locations</h2>
                    <p class="text-sm text-slate-600 mb-8">Visit us at any of our offices across Australia.</p>

                    <div class="space-y-4">
                        @foreach ([
                            ['Australian Capital Territory', "Unit 12/3 Barrier Street\nFyshwick ACT 2609"],
                            ['New South Wales', "3/39 Marion Street\nParramatta NSW 2144"],
                            ['Tasmania', "Level 1/221 Liverpool Street\nHobart TAS 7000"],
                            ['South Australia', "5/198 Tapleys Hill Road\nSeaton SA 5023"],
                        ] as [$region, $address])
                            <div class="ca-office-card flex gap-4">
                                <div class="ca-office-card__icon">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-navy-900">{{ $region }}</h3>
                                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $address }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
