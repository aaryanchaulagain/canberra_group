@extends('layouts.cbr-home-loan')

@section('meta_title', 'Home Loan Calculators | CBR Home Loan')
@section('meta_description', 'Estimate borrowing power, loan repayments and refinance savings with CBR Home Loan calculators.')
@section('canonical', site_url('/calculators'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Home Loan Calculators</h1>
            <p>Quick estimates to help you plan — speak with a broker for personalised advice.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container grid md:grid-cols-3 gap-6">
            @foreach ([
                ['Borrowing Power Calculator', 'Estimate how much you may be able to borrow based on income and expenses.', '/calculators/borrowing-power'],
                ['Loan Repayment Calculator', 'Calculate indicative monthly repayments for a loan amount.', '/calculators/loan-repayment'],
                ['Refinance Savings Calculator', 'Compare potential annual savings from a lower interest rate.', '/calculators/refinance-savings'],
            ] as [$title, $text, $url])
                <a href="{{ site_url($url) }}" class="hl-card group">
                    <h2 class="hl-card__title group-hover:text-gold-600 transition">{{ $title }}</h2>
                    <p class="hl-card__text">{{ $text }}</p>
                    <span class="hl-card__link">Use calculator &rarr;</span>
                </a>
            @endforeach
        </div>
        <div class="hl-container max-w-3xl mt-10">
            <x-cbr-home-loan.calculator-disclaimer />
        </div>
    </section>
@endsection
