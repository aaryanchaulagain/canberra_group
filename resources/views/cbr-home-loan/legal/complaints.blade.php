@extends('layouts.cbr-home-loan')

@section('meta_title', $pageTitle.' | CBR Home Loan')
@section('canonical', site_url('/complaints'))

@section('content')
    <section class="hl-page-hero"><div class="hl-container"><h1>{{ $pageTitle }}</h1></div></section>
    <section class="hl-section"><div class="hl-container max-w-3xl hl-prose text-sm">
        <p>CBR Home Loan is committed to resolving complaints fairly and promptly.</p>
        <h2>Step 1 — Contact us</h2>
        <p>Please contact us via the details on our <a href="{{ site_url('/contact') }}">Apply Now</a> page with details of your concern. We aim to acknowledge complaints within 2 business days.</p>
        <h2>Step 2 — Internal review</h2>
        <p>We will investigate your complaint and provide a response. If we cannot resolve the matter, we will explain your options.</p>
        <h2>Step 3 — External dispute resolution</h2>
        <p>If you are not satisfied with our response, you may refer your complaint to the Australian Financial Complaints Authority (AFCA). Visit <a href="https://www.afca.org.au" target="_blank" rel="noopener">afca.org.au</a> for more information.</p>
    </div></section>
@endsection
