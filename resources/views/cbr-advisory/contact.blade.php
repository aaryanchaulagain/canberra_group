@extends('layouts.master')

@section('title', 'Book a Consultation')
@section('meta_description', 'Book a consultation with CBR Advisory for business advisory, tax advisory, cash flow planning, structuring and virtual CFO support.')
@section('canonical', site_url('/contact'))

@section('content')
    <x-ui.page-hero
        title="Book a Consultation"
        description="Tell us what you need help with and our advisory team will be in touch."
        :breadcrumbs="[__('Home') => site_route('home'), __('Contact') => null]"
    />

    <section class="section-padding bg-surface-50">
        <div class="container-site">
            <x-ui.flash-messages />
            <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr]">
                <aside class="card-premium h-fit">
                    <h2 class="text-xl font-semibold text-navy-900">Contact details</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Use this form for business advisory, tax advisory, cash flow planning, structuring and reporting support.</p>
                    <dl class="space-y-6">
                        @if ($settings->get('office_address'))
                            <div><dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Address') }}</dt><dd class="mt-1 text-sm">{{ $settings->get('office_address') }}</dd></div>
                        @endif
                        @if ($settings->get('contact_phone'))
                            <div><dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Phone') }}</dt><dd class="mt-1"><a href="tel:{{ preg_replace('/\s+/', '', $settings->get('contact_phone')) }}" class="link-gold">{{ $settings->get('contact_phone') }}</a></dd></div>
                        @endif
                        @if ($settings->get('contact_email'))
                            <div><dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Email') }}</dt><dd class="mt-1"><a href="mailto:{{ $settings->get('contact_email') }}" class="link-gold">{{ $settings->get('contact_email') }}</a></dd></div>
                        @endif
                    </dl>
                </aside>

                <div class="card-premium">
                    <form action="{{ site_route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                            <label for="hp_check">Leave blank</label>
                            <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="form-label">Full name</label>
                                <input id="name" name="name" value="{{ old('name') }}" class="form-input" required autocomplete="name">
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="company" class="form-label">Business name</label>
                                <input id="company" name="company" value="{{ old('company') }}" class="form-input" autocomplete="organization">
                                @error('company')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input" required autocomplete="email">
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="form-label">Phone</label>
                                <input id="phone" name="phone" value="{{ old('phone') }}" class="form-input" autocomplete="tel">
                                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="service_interested" class="form-label">Service needed</label>
                                <select id="service_interested" name="service_interested" class="form-select">
                                    <option value="">Select a service</option>
                                    @foreach (['Business Advisory', 'Tax Advisory', 'Virtual CFO Services', 'Cash Flow Planning', 'Business Structuring', 'Startup Advisory', 'Growth Strategy', 'Management Reporting', 'ATO & Compliance Support', 'Business Purchase and Sale Advisory'] as $service)
                                        <option value="{{ $service }}" @selected(old('service_interested') === $service)>{{ $service }}</option>
                                    @endforeach
                                </select>
                                @error('service_interested')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="business_stage" class="form-label">Business stage</label>
                                <select id="business_stage" name="business_stage" class="form-select">
                                    <option value="">Select stage</option>
                                    @foreach (['Startup', 'Growing business', 'Established business', 'Restructuring', 'Not sure'] as $stage)
                                        <option value="{{ $stage }}" @selected(old('business_stage') === $stage)>{{ $stage }}</option>
                                    @endforeach
                                </select>
                                @error('business_stage')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="preferred_contact_method" class="form-label">Preferred contact method</label>
                                <select id="preferred_contact_method" name="preferred_contact_method" class="form-select">
                                    <option value="">Select preference</option>
                                    @foreach (['Phone', 'Email', 'Either phone or email'] as $method)
                                        <option value="{{ $method }}" @selected(old('preferred_contact_method') === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                                @error('preferred_contact_method')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" class="form-textarea" rows="5" required placeholder="Briefly tell us what you need help with.">{{ old('message') }}</textarea>
                                @error('message')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Submit Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
