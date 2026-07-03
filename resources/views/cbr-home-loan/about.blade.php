@extends('layouts.master')

@section('title', 'About Us')
@section('meta_description', 'About CBR Home Loan — expert mortgage brokers serving Canberra and Australia.')

@section('content')
    <x-ui.page-hero
        title="About CBR Home Loan"
        description="We simplify the home loan process with expert advice, lender access, and genuine care for your goals."
        :breadcrumbs="[__('Home') => site_route('home'), __('About') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site max-w-3xl">
            <div class="prose prose-slate max-w-none">
                <p class="text-lg text-slate-700 leading-relaxed">
                    CBR Home Loan is part of Canberra Financial Group. Our accredited mortgage brokers compare products from a broad
                    panel of lenders to secure competitive rates and loan structures tailored to your needs.
                </p>
                <p class="text-slate-600 leading-relaxed">
                    Whether you're buying your first home, expanding an investment portfolio, or refinancing for a better deal,
                    we guide you through every step with transparency and expertise.
                </p>
            </div>
            <div class="mt-12 grid gap-4 sm:grid-cols-3">
                @foreach ([['500+', 'Loans Settled'], ['40+', 'Lender Partners'], ['$0', 'Broker Fee*']] as [$stat, $label])
                    <div class="card-premium text-center">
                        <p class="font-display text-2xl font-semibold text-gold-600">{{ $stat }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-4 text-xs text-slate-400">*In most cases, our service is paid by the lender.</p>
        </div>
    </section>

    <x-ui.cta title="Speak With a Broker" :button-url="site_route('contact')" />
@endsection
