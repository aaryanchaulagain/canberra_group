@extends('layouts.cbr-home-loan')

@section('meta_title', $pageTitle.' | CBR Home Loan')
@section('canonical', site_url('/privacy-policy'))

@section('content')
    <section class="hl-page-hero"><div class="hl-container"><h1>{{ $pageTitle }}</h1></div></section>
    <section class="hl-section"><div class="hl-container max-w-3xl hl-prose text-sm">
        <p>CBR Home Loan (part of Canberra Financial Group) respects your privacy and is committed to protecting personal information in accordance with the Australian Privacy Act 1988.</p>
        <h2>Information we collect</h2>
        <p>We may collect personal information you provide through enquiry forms, applications, phone calls and email correspondence. This may include your name, contact details, financial information and property details relevant to your loan enquiry.</p>
        <h2>How we use information</h2>
        <p>We use your information to assess your enquiry, provide broking services, communicate with lenders on your behalf, and meet legal and compliance obligations.</p>
        <h2>Disclosure</h2>
        <p>We may disclose information to lenders, valuers, insurers, legal practitioners and service providers involved in your loan application, and to regulators where required by law.</p>
        <h2>Contact</h2>
        <p>For privacy enquiries, contact us via the details on our <a href="{{ site_url('/contact') }}">Apply Now</a> page.</p>
    </div></section>
@endsection
