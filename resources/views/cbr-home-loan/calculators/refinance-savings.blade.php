@extends('layouts.cbr-home-loan')

@section('meta_title', 'Refinance Savings Calculator | CBR Home Loan')
@section('meta_description', 'Estimate potential annual savings from refinancing your home loan with CBR Home Loan.')
@section('canonical', site_url('/calculators/refinance-savings'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Refinance Savings Calculator</h1>
            <p>Compare indicative annual savings between your current and a new interest rate.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container max-w-4xl grid lg:grid-cols-2 gap-8">
            <div class="hl-calc-panel" data-calculator="refinance-savings">
                <div>
                    <label class="hl-label">Current loan balance</label>
                    <input type="text" data-rf-balance class="hl-input" placeholder="$450,000" value="450000">
                </div>
                <div>
                    <label class="hl-label">Current interest rate (% p.a.)</label>
                    <input type="number" step="0.01" data-rf-current class="hl-input" value="6.8">
                </div>
                <div>
                    <label class="hl-label">New interest rate (% p.a.)</label>
                    <input type="number" step="0.01" data-rf-new class="hl-input" value="6.1">
                </div>
                <div>
                    <label class="hl-label">Remaining loan term (years)</label>
                    <input type="number" data-rf-term class="hl-input" value="25">
                </div>
            </div>
            <div>
                <div class="hl-calc-result">
                    <p class="text-sm text-slate-300">Estimated annual saving</p>
                    <p class="hl-calc-result__value" data-rf-result>$0</p>
                </div>
                <div class="mt-6 space-y-4">
                    <x-cbr-home-loan.calculator-disclaimer />
                    <a href="{{ site_url('/services/refinancing') }}" class="hl-btn hl-btn--primary w-full text-center">Explore Refinancing</a>
                </div>
            </div>
        </div>
    </section>
@endsection
