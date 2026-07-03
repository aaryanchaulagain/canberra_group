@extends('layouts.master')

@section('title', 'Contact Us')
@section('meta_description', 'Contact Canberra Financial Group. Speak with our team about accounting, home loans, and financial advisory services.')

@section('content')
    <x-ui.page-hero
        title="Contact Us"
        description="Reach out to our team and we'll connect you with the right specialist."
        :breadcrumbs="[site_config('name') => site_route('home'), 'Contact' => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <x-ui.flash-messages />
            <div class="grid gap-12 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <h2 class="text-2xl font-semibold text-navy-900">{{ __('Get in Touch') }}</h2>
                    <p class="mt-4 text-slate-600">{{ __('We typically respond within one business day.') }}</p>
                    <dl class="mt-8 space-y-6">
                        @if ($settings->get('office_address'))
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Address') }}</dt>
                                <dd class="mt-1 text-sm text-slate-700">{{ $settings->get('office_address') }}</dd>
                            </div>
                        @endif
                        @if ($settings->get('contact_phone'))
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Phone') }}</dt>
                                <dd class="mt-1"><a href="tel:{{ preg_replace('/\s+/', '', $settings->get('contact_phone')) }}" class="link-gold">{{ $settings->get('contact_phone') }}</a></dd>
                            </div>
                        @endif
                        @if ($settings->get('contact_email'))
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ __('Email') }}</dt>
                                <dd class="mt-1"><a href="mailto:{{ $settings->get('contact_email') }}" class="link-gold">{{ $settings->get('contact_email') }}</a></dd>
                            </div>
                        @endif
                    </dl>
                </div>
                <div class="lg:col-span-3">
                    <div class="card-premium">
                        <x-ui.contact-form />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
