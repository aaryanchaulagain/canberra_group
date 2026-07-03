@extends('layouts.cbr-home-loan')

@section('meta_title', 'FAQs | CBR Home Loan')
@section('meta_description', 'Answers to common home loan and mortgage broking questions from CBR Home Loan.')
@section('canonical', site_url('/faqs'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Frequently Asked Questions</h1>
            <p>Clear answers about our broking service and the lending process.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container max-w-3xl">
            @if ($faqs->isNotEmpty())
                <x-cbr-home-loan.faq-accordion :faqs="$faqs" />
            @else
                <p class="text-center text-slate-500">No FAQs published yet.</p>
            @endif
            <div class="text-center mt-10">
                <p class="text-slate-600 mb-4">Still have questions?</p>
                <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary">Contact Our Team</a>
            </div>
        </div>
    </section>
@endsection
