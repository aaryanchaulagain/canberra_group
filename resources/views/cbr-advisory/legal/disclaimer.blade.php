@extends('layouts.master')

@section('title', 'Disclaimer')
@section('meta_description', 'General information disclaimer for CBR Asset Finance.')
@section('canonical', site_url('/disclaimer'))

@section('content')
    <x-ui.page-hero
        title="Disclaimer"
        description="Important information about the content on this website."
        :breadcrumbs="[__('Home') => site_route('home'), __('Disclaimer') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site max-w-3xl prose prose-slate">
            <p>{{ config('cbr-asset-finance.compliance.disclaimer') }}</p>
            <p>CBR Asset Finance does not guarantee approval, interest rates, settlement timing, tax outcomes or any specific financial result. Outcomes depend on your circumstances, the asset, lender criteria and external factors.</p>
            <p>Nothing on this website is intended to be personal financial product advice. If you require personal advice, please speak with an appropriately licensed professional.</p>
            <p>Any examples or resources are provided for general education only and should not be relied on as a substitute for professional advice.</p>
            <p>Speak with your accountant or tax adviser regarding the tax treatment of any finance arrangement.</p>
        </div>
    </section>
@endsection
