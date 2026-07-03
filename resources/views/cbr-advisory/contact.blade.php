@extends('layouts.master')

@section('title', 'Contact Us')
@section('meta_description', 'Contact CBR Advisory for financial planning and wealth advice.')

@section('content')
    <x-ui.page-hero title="Contact Us" :breadcrumbs="[__('Home') => site_route('home'), __('Contact') => null]" />

    <section class="section-padding bg-white">
        <div class="container-site">
            <x-ui.flash-messages />
            <div class="grid gap-12 lg:grid-cols-5">
                <div class="lg:col-span-2">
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
                </div>
                <div class="lg:col-span-3"><div class="card-premium"><x-ui.contact-form /></div></div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-surface-50">
        <div class="container-site max-w-3xl">
            <div class="card-premium">
                <x-ui.lead-form service-type="Advisory Enquiry" :heading="__('Financial Advisory Enquiry')" />
            </div>
        </div>
    </section>
@endsection
