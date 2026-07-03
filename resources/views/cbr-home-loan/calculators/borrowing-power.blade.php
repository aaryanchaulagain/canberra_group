@extends('layouts.cbr-home-loan')

@section('meta_title', 'Borrowing Power Calculator | CBR Home Loan')
@section('meta_description', 'Estimate your potential borrowing capacity with the CBR Home Loan borrowing power calculator.')
@section('canonical', site_url('/calculators/borrowing-power'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Borrowing Power Calculator</h1>
            <p>Indicative estimate based on income, expenses and loan term.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container max-w-4xl grid lg:grid-cols-2 gap-8">
            <div class="hl-calc-panel" data-calculator="borrowing-power">
                <div>
                    <label class="hl-label">Annual gross income</label>
                    <input type="text" data-bp-income class="hl-input" placeholder="$120,000" value="120000">
                </div>
                <div>
                    <label class="hl-label">Annual living expenses</label>
                    <input type="text" data-bp-expenses class="hl-input" placeholder="$40,000" value="40000">
                </div>
                <div>
                    <label class="hl-label">Indicative interest rate (% p.a.)</label>
                    <input type="number" step="0.01" data-bp-rate class="hl-input" value="6.5">
                </div>
                <div>
                    <label class="hl-label">Loan term (years)</label>
                    <input type="number" data-bp-term class="hl-input" value="30">
                </div>
            </div>
            <div>
                <div class="hl-calc-result">
                    <p class="text-sm text-slate-300">Estimated borrowing capacity</p>
                    <p class="hl-calc-result__value" data-bp-result>$0</p>
                </div>
                <div class="mt-6 space-y-4">
                    <x-cbr-home-loan.calculator-disclaimer />
                    <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary w-full text-center">Get a Personal Assessment</a>
                </div>
            </div>
        </div>
    </section>
@endsection
