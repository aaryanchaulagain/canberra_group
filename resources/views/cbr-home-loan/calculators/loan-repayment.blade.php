@extends('layouts.cbr-home-loan')

@section('meta_title', 'Loan Repayment Calculator | CBR Home Loan')
@section('meta_description', 'Calculate indicative monthly home loan repayments with CBR Home Loan.')
@section('canonical', site_url('/calculators/loan-repayment'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Loan Repayment Calculator</h1>
            <p>See indicative monthly repayments for principal and interest loans.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container max-w-4xl grid lg:grid-cols-2 gap-8">
            <div class="hl-calc-panel" data-calculator="loan-repayment">
                <div>
                    <label class="hl-label">Loan amount</label>
                    <input type="text" data-lr-amount class="hl-input" placeholder="$500,000" value="500000">
                </div>
                <div>
                    <label class="hl-label">Interest rate (% p.a.)</label>
                    <input type="number" step="0.01" data-lr-rate class="hl-input" value="6.25">
                </div>
                <div>
                    <label class="hl-label">Loan term (years)</label>
                    <input type="number" data-lr-term class="hl-input" value="30">
                </div>
            </div>
            <div>
                <div class="hl-calc-result">
                    <p class="text-sm text-slate-300">Estimated monthly repayment</p>
                    <p class="hl-calc-result__value" data-lr-result>$0</p>
                </div>
                <div class="mt-6 space-y-4">
                    <x-cbr-home-loan.calculator-disclaimer />
                    <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary w-full text-center">Discuss Your Options</a>
                </div>
            </div>
        </div>
    </section>
@endsection
