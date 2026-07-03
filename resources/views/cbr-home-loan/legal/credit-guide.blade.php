@extends('layouts.cbr-home-loan')

@section('meta_title', $pageTitle.' | CBR Home Loan')
@section('canonical', site_url('/credit-guide'))

@section('content')
    <section class="hl-page-hero"><div class="hl-container"><h1>{{ $pageTitle }}</h1></div></section>
    <section class="hl-section"><div class="hl-container max-w-3xl hl-prose text-sm">
        <p>This Credit Guide provides important information about the credit assistance services offered by CBR Home Loan.</p>
        <h2>Who we are</h2>
        <p>CBR Home Loan provides mortgage broking services as part of Canberra Financial Group. We assist clients to apply for credit products from lenders on our panel.</p>
        <h2>How we are paid</h2>
        <p>In most cases we receive commission from the lender if your loan settles. Any fees payable by you will be disclosed before you proceed. We will not charge hidden fees.</p>
        <h2>Your obligations</h2>
        <p>You must provide accurate and complete information. Lending decisions are made by lenders based on their criteria and responsible lending obligations.</p>
        <h2>Dispute resolution</h2>
        <p>If you have a complaint, please refer to our <a href="{{ site_url('/complaints') }}">Complaints</a> page for the internal and external dispute resolution process.</p>
    </div></section>
@endsection
