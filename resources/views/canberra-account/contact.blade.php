@extends('layouts.canberra-account')

@section('meta_title', 'Contact Us | Canberra Accountants')
@section('meta_description', 'Get in touch with Canberra Accountants. Offices in ACT, NSW, Tasmania and South Australia.')
@section('canonical', site_url('/contact'))

@section('content')
    <section class="bg-navy-950 py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="font-serif text-4xl text-white">Contact Us</h1>
            <p class="mt-4 text-slate-300">We'd love to hear from you. Reach out to any of our offices nationwide.</p>
        </div>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4">
        <x-ui.flash-messages />

        <div class="grid lg:grid-cols-2 gap-16">
            <form id="consultation-form" action="{{ site_route('contact.store') }}" method="POST" class="space-y-6 scroll-mt-28">
                @csrf
                <input type="hidden" name="form_type" value="contact">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <p class="text-sm text-slate-600">Book a consultation with our team. You will receive a confirmation email once we have reviewed your request.</p>

                <div>
                    <label class="block text-sm font-medium text-navy-900 mb-1">Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 focus:border-gold-500 focus:ring-gold-500">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-navy-900 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-900 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-300">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-900 mb-1">Company</label>
                    <input type="text" name="company" value="{{ old('company') }}" class="w-full rounded-lg border-slate-300">
                    @error('company')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-900 mb-1">Service Interested In</label>
                    <select name="service_interested" class="w-full rounded-lg border-slate-300">
                        <option value="">Select a service</option>
                        <option value="Accounting &amp; Financial Reporting" @selected(old('service_interested') === 'Accounting & Financial Reporting')>Accounting &amp; Financial Reporting</option>
                        <option value="Business Advisory &amp; Growth Advisory" @selected(old('service_interested') === 'Business Advisory & Growth Advisory')>Business Advisory &amp; Growth Advisory</option>
                        <option value="Business Structuring &amp; Asset Protection" @selected(old('service_interested') === 'Business Structuring & Asset Protection')>Business Structuring &amp; Asset Protection</option>
                        <option value="Self-Managed Super Funds (SMSF)" @selected(old('service_interested') === 'Self-Managed Super Funds (SMSF)')>Self-Managed Super Funds (SMSF)</option>
                        <option value="Tax Planning &amp; Wealth Strategies" @selected(old('service_interested') === 'Tax Planning & Wealth Strategies')>Tax Planning &amp; Wealth Strategies</option>
                        <option value="Taxation Advisory &amp; Compliance" @selected(old('service_interested') === 'Taxation Advisory & Compliance')>Taxation Advisory &amp; Compliance</option>
                    </select>
                    @error('service_interested')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-900 mb-1">Message *</label>
                    <textarea name="message" rows="5" required class="w-full rounded-lg border-slate-300">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="px-8 py-3 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800 transition">Book Consultation</button>
            </form>

            <div>
                <h2 class="font-serif text-2xl text-navy-900 mb-6">Office Locations</h2>
                <div class="space-y-6">
                    <div class="p-6 bg-slate-50 rounded-xl">
                        <h3 class="font-semibold text-navy-900">Australian Capital Territory</h3>
                        <p class="mt-2 text-sm text-slate-600 whitespace-pre-line">Unit 12/3 Barrier Street
Fyshwick ACT 2609</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-xl">
                        <h3 class="font-semibold text-navy-900">New South Wales</h3>
                        <p class="mt-2 text-sm text-slate-600 whitespace-pre-line">3/39 Marion Street
Parramatta NSW 2144</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-xl">
                        <h3 class="font-semibold text-navy-900">Tasmania</h3>
                        <p class="mt-2 text-sm text-slate-600 whitespace-pre-line">Level 1/221 Liverpool Street
Hobart TAS 7000</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-xl">
                        <h3 class="font-semibold text-navy-900">South Australia</h3>
                        <p class="mt-2 text-sm text-slate-600 whitespace-pre-line">5/198 Tapleys Hill Road
Seaton SA 5023</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
