@extends('layouts.master')

@section('title', 'Privacy Policy')
@section('meta_description', 'Privacy Policy for CBR Asset Finance.')
@section('canonical', site_url('/privacy-policy'))

@section('content')
    <x-ui.page-hero
        title="Privacy Policy"
        description="How CBR Asset Finance handles information submitted through this website."
        :breadcrumbs="[__('Home') => site_route('home'), __('Privacy Policy') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site max-w-3xl prose prose-slate">
            <p>CBR Asset Finance collects information you provide through enquiry and quote forms so we can respond to your request and discuss relevant asset finance options.</p>
            <p>Information may include your name, business name, contact details, asset details and message. We use this information for communication, administration and service delivery purposes.</p>
            <p>We take reasonable steps to protect personal information. Please avoid submitting sensitive information through website forms unless it is necessary for your enquiry.</p>
            <p>To request access to, or correction of, personal information we hold about you, please contact us through the details listed on this website.</p>
        </div>
    </section>
@endsection
