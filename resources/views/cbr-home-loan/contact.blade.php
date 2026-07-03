@extends('layouts.cbr-home-loan')

@section('meta_title', 'Apply Now | CBR Home Loan')
@section('meta_description', 'Apply for a home loan assessment with CBR Home Loan. Speak with an experienced mortgage broker.')
@section('canonical', site_url('/contact'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Apply Now</h1>
            <p>Complete the form below and a broker will contact you to discuss your lending needs.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                <div class="hl-card">
                    <x-cbr-home-loan.apply-form />
                </div>
            </div>
            <aside class="space-y-6">
                <div class="hl-card">
                    <h2 class="font-serif text-xl font-semibold text-navy-900">Contact Details</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        @if ($settings->get('contact_phone'))
                            <div><dt class="text-slate-500">Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', $settings->get('contact_phone')) }}" class="text-gold-600">{{ $settings->get('contact_phone') }}</a></dd></div>
                        @endif
                        @if ($settings->get('contact_email'))
                            <div><dt class="text-slate-500">Email</dt><dd><a href="mailto:{{ $settings->get('contact_email') }}" class="text-gold-600">{{ $settings->get('contact_email') }}</a></dd></div>
                        @endif
                        @if ($settings->get('office_address'))
                            <div><dt class="text-slate-500">Office</dt><dd class="text-slate-700">{{ $settings->get('office_address') }}</dd></div>
                        @endif
                    </dl>
                </div>
                <x-cbr-home-loan.disclaimer :compact="true" />
            </aside>
        </div>
    </section>
@endsection
