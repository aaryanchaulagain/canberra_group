@extends('layouts.cbr-home-loan')

@section('meta_title', $pageTitle.' | CBR Home Loan')
@section('canonical', site_url('/terms'))

@section('content')
    <section class="hl-page-hero"><div class="hl-container"><h1>{{ $pageTitle }}</h1></div></section>
    <section class="hl-section"><div class="hl-container max-w-3xl hl-prose text-sm">
        <p>By using this website you agree to these terms. The content on this site is general information only and does not constitute personal financial advice.</p>
        <h2>Website use</h2>
        <p>You must not misuse this website or attempt to interfere with its operation. Information is provided in good faith but may change without notice.</p>
        <h2>No guarantees</h2>
        <p>CBR Home Loan does not guarantee loan approval, interest rates, lending outcomes or calculator accuracy. All lending is subject to lender assessment.</p>
        <h2>Intellectual property</h2>
        <p>Content on this website is owned by Canberra Financial Group unless otherwise stated and may not be reproduced without permission.</p>
    </div></section>
@endsection
