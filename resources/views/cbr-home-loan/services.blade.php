@extends('layouts.cbr-home-loan')

@section('meta_title', 'Home Loan Services | CBR Home Loan')
@section('meta_description', 'First home buyer loans, refinancing, investment finance, construction loans and more from CBR Home Loan brokers.')
@section('canonical', site_url('/services'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Loan Services</h1>
            <p>Specialist mortgage solutions for every stage of your property journey.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($services as $service)
                    <x-cbr-home-loan.service-card :service="$service" />
                @empty
                    <p class="col-span-full text-center text-slate-500">No services published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="hl-section hl-section--muted">
            <div class="hl-container max-w-3xl">
                <h2 class="hl-heading text-center mb-10">Frequently Asked Questions</h2>
                <x-cbr-home-loan.faq-accordion :faqs="$faqs" />
            </div>
        </section>
    @endif

    <section class="hl-section hl-section--dark text-center">
        <div class="hl-container max-w-xl">
            <h2 class="hl-heading">Not Sure Which Loan Fits?</h2>
            <p class="hl-subtext mx-auto mt-4">Book a no-obligation discussion with our team.</p>
            <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--gold mt-8">Apply Now</a>
        </div>
    </section>
@endsection
