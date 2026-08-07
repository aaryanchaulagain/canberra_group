@extends('layouts.master')

@php
    $faqs = $faqs ?? [];
    $helpTopics = $helpTopics ?? [];
    $assetTypes = $assetTypes ?? [];
    $phone = $settings->get('contact_phone');
    $email = $settings->get('contact_email');
    $address = $settings->get('office_address');
    $hours = $settings->get('business_hours');
    $hasVerifiedLocation = filled($address) && ! str_contains(strtolower((string) $address), 'placeholder');
@endphp

@section('title', 'Contact CBR Asset Finance | Asset Finance Canberra')
@section('meta_description', 'Contact CBR Asset Finance to discuss vehicle, equipment, machinery or commercial asset finance requirements.')
@section('canonical', site_url('/contact'))

@section('structured_data')
@if (! empty($faqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endsection

@section('content')
    @if (session('success'))
        <section class="af-dark">
            <div class="container-site py-20 text-center md:py-28">
                <p class="af-eyebrow">Thank You</p>
                <h1 class="af-contact-hero-title mt-5 font-display font-semibold text-white">We've Received Your Enquiry.</h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-300 md:text-lg">
                    Thanks for contacting CBR Asset Finance. Your enquiry has been submitted successfully.
                </p>
                <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-400">
                    A member of our team will contact you using the details provided.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ site_route('home') }}" class="btn btn-primary btn-lg">Return Home</a>
                    <a href="{{ site_route('resources') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Our Resources</a>
                </div>
            </div>
        </section>
    @else
        {{-- Hero --}}
        <section class="af-dark relative overflow-hidden">
            <div class="container-site relative grid gap-10 py-16 lg:grid-cols-2 lg:items-center lg:py-20">
                <div>
                    <p class="af-eyebrow">Contact CBR Asset Finance</p>
                    <h1 class="af-contact-hero-title mt-5 max-w-xl font-display font-semibold text-white">
                        Let's Talk About Your Next Asset.
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                        Whether you're planning to purchase a business vehicle, upgrade equipment, invest in machinery or simply want to understand your options, our team is here to start the conversation.
                    </p>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-400">
                        You don't need to know exactly which finance structure you need. Tell us what you're looking to achieve and we'll discuss the next steps with you.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#enquiry-form" class="btn btn-primary btn-lg">Start Your Enquiry</a>
                        <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Services</a>
                    </div>
                </div>

                <aside class="af-contact-panel" aria-label="Speak with our team">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--af-copper-soft)]">Speak With Our Team</p>
                    <dl class="mt-6 space-y-5">
                        @if ($phone)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Phone</dt>
                                <dd class="mt-1"><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-lg font-semibold text-white hover:text-[color:var(--af-copper-soft)]">{{ $phone }}</a></dd>
                            </div>
                        @endif
                        @if ($email)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Email</dt>
                                <dd class="mt-1"><a href="mailto:{{ $email }}" class="text-lg font-semibold text-white hover:text-[color:var(--af-copper-soft)]">{{ $email }}</a></dd>
                            </div>
                        @endif
                        @if ($address)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Location</dt>
                                <dd class="mt-1 text-lg font-semibold text-white">{{ $address }}</dd>
                            </div>
                        @endif
                        @if ($hours)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Business Hours</dt>
                                <dd class="mt-1 text-lg font-semibold text-white">{{ $hours }}</dd>
                            </div>
                        @endif
                    </dl>
                    <a href="{{ site_route('resources') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                        Want to understand asset finance first? <span aria-hidden="true">→</span>
                    </a>
                </aside>
            </div>
        </section>

        {{-- Intro --}}
        <section class="af-contact-section bg-white">
            <div class="container-site max-w-3xl text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">How Can We Help?</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Start With What You're Looking to Finance.</h2>
                <p class="mx-auto mt-5 leading-relaxed text-slate-600">
                    Every enquiry begins differently. You might already know exactly which asset you're purchasing, or you may still be comparing your options.
                </p>
                <p class="mx-auto mt-4 leading-relaxed text-slate-600">
                    Tell us a little about what you need and our team can better understand your enquiry.
                </p>
            </div>
        </section>

        {{-- Form --}}
        <section id="enquiry-form" class="af-contact-section scroll-mt-28 bg-[#F8F8F5]">
            <div class="container-site grid gap-10 lg:grid-cols-[0.9fr_1.2fr] lg:gap-12">
                <aside>
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Finance Enquiry</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Tell Us About Your Next Purchase.</h2>
                    <p class="mt-5 leading-relaxed text-slate-600">
                        Complete the form with the details you already know. You don't need to have every answer before getting in touch.
                    </p>
                    <p class="mt-4 leading-relaxed text-slate-600">
                        We'll use the information you provide to understand the nature of your enquiry and contact you regarding the next steps.
                    </p>

                    <p class="mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">What Can We Help With?</p>
                    <ul class="mt-4 divide-y divide-surface-200 border-y border-surface-200">
                        @foreach ($helpTopics as $topic)
                            <li class="py-2.5 text-sm font-semibold text-navy-900">{{ $topic }}</li>
                        @endforeach
                    </ul>
                </aside>

                <div class="af-contact-form-panel">
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            <p class="font-semibold">Please correct the errors below.</p>
                        </div>
                    @endif

                    <form action="{{ site_route('contact.store') }}" method="POST" class="space-y-5" novalidate>
                        @csrf
                        <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                            <label for="hp_check">Leave blank</label>
                            <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="first_name" class="form-label">First Name <span class="text-red-600">*</span></label>
                                <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="form-input af-form-control" required autocomplete="given-name">
                                @error('first_name')<p class="form-error">{{ $message }}</p>@enderror
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="last_name" class="form-label">Last Name <span class="text-red-600">*</span></label>
                                <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-input af-form-control" required autocomplete="family-name">
                                @error('last_name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="form-label">Email Address <span class="text-red-600">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input af-form-control" required autocomplete="email">
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="form-label">Phone Number <span class="text-red-600">*</span></label>
                                <input id="phone" name="phone" value="{{ old('phone') }}" class="form-input af-form-control" required autocomplete="tel">
                                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="business_name" class="form-label">Business Name</label>
                                <input id="business_name" name="business_name" value="{{ old('business_name') }}" class="form-input af-form-control" autocomplete="organization">
                                @error('business_name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="abn" class="form-label">ABN <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="abn" name="abn" value="{{ old('abn') }}" class="form-input af-form-control">
                                @error('abn')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="asset_type" class="form-label">What are you looking to finance? <span class="text-red-600">*</span></label>
                                <select id="asset_type" name="asset_type" class="form-select af-form-control" required>
                                    <option value="">Select an option</option>
                                    @foreach ($assetTypes as $type)
                                        <option value="{{ $type }}" @selected(old('asset_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('asset_type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="asset_condition" class="form-label">Asset Condition</label>
                                <select id="asset_condition" name="asset_condition" class="form-select af-form-control">
                                    <option value="">Select</option>
                                    @foreach (['New', 'Used', 'Not Sure Yet'] as $condition)
                                        <option value="{{ $condition }}" @selected(old('asset_condition') === $condition)>{{ $condition }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="estimated_purchase_price" class="form-label">Estimated Asset Value</label>
                                <input id="estimated_purchase_price" name="estimated_purchase_price" value="{{ old('estimated_purchase_price') }}" class="form-input af-form-control">
                                <p class="mt-1.5 text-xs text-slate-500">An estimate is fine.</p>
                            </div>
                            <div>
                                <label for="deposit_contribution" class="form-label">Deposit / Contribution <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="deposit_contribution" name="deposit_contribution" value="{{ old('deposit_contribution') }}" class="form-input af-form-control">
                            </div>
                            <div>
                                <label for="business_trading_time" class="form-label">Business Trading Time <span class="font-normal text-slate-500">(optional)</span></label>
                                <select id="business_trading_time" name="business_trading_time" class="form-select af-form-control">
                                    <option value="">Select</option>
                                    @foreach (['Not yet trading', 'Under 12 months', '1–2 years', '2–5 years', '5+ years'] as $option)
                                        <option value="{{ $option }}" @selected(old('business_trading_time') === $option)>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="preferred_contact_method" class="form-label">Preferred Contact Method</label>
                                <select id="preferred_contact_method" name="preferred_contact_method" class="form-select af-form-control">
                                    <option value="">Select</option>
                                    @foreach (['Phone', 'Email'] as $method)
                                        <option value="{{ $method }}" @selected(old('preferred_contact_method') === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="best_time_to_contact" class="form-label">Best Time to Contact <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="best_time_to_contact" name="best_time_to_contact" value="{{ old('best_time_to_contact') }}" class="form-input af-form-control">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="form-label">Message / Tell Us About Your Finance Needs <span class="text-red-600">*</span></label>
                            <textarea id="message" name="message" rows="5" class="form-textarea af-form-control" required>{{ old('message') }}</textarea>
                            @error('message')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="flex items-start gap-3 text-sm leading-relaxed text-slate-600">
                                <input type="checkbox" name="privacy_consent" value="1" class="mt-1 h-4 w-4 rounded border-surface-300 text-[color:var(--af-copper)] focus:ring-[color:var(--af-copper)]" @checked(old('privacy_consent')) required>
                                <span>
                                    I acknowledge that the information I provide will be handled in accordance with the
                                    <a href="{{ site_route('privacy-policy') }}" class="font-semibold text-navy-900 underline">Privacy Policy</a>
                                    and may be used by CBR Asset Finance to contact me regarding my enquiry.
                                </span>
                            </label>
                            @error('privacy_consent')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto">Send My Enquiry</button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Contact options --}}
        <section class="af-contact-section bg-white">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Contact Options</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Choose the Way That Works for You.</h2>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @if ($phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="af-contact-option">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">Call Us</p>
                            <h3 class="mt-4 font-display text-2xl text-navy-900">Have a question or prefer to speak with someone?</h3>
                            <p class="mt-4 text-sm font-semibold text-navy-900">{{ $phone }}</p>
                        </a>
                    @endif
                    @if ($email)
                        <a href="mailto:{{ $email }}" class="af-contact-option">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">Email Us</p>
                            <h3 class="mt-4 font-display text-2xl text-navy-900">Send your enquiry or supporting information.</h3>
                            <p class="mt-4 text-sm font-semibold text-navy-900">{{ $email }}</p>
                        </a>
                    @endif
                    <a href="#enquiry-form" class="af-contact-option">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">Finance Enquiry</p>
                        <h3 class="mt-4 font-display text-2xl text-navy-900">Tell us about the asset you're planning to purchase.</h3>
                        <p class="mt-4 text-sm font-semibold text-navy-900">Start Online Enquiry →</p>
                    </a>
                </div>
            </div>
        </section>

        {{-- Location --}}
        <section class="af-contact-section bg-[#F8F8F5]">
            <div class="container-site max-w-3xl text-center">
                @if ($hasVerifiedLocation)
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Visit Us</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Visit CBR Asset Finance</h2>
                    <p class="mt-5 text-lg font-semibold text-navy-900">{{ $address }}</p>
                    <p class="mt-3 leading-relaxed text-slate-600">Contact our team to arrange a suitable time to discuss your enquiry.</p>
                @else
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Reach</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Supporting Canberra and Australian Businesses.</h2>
                    <p class="mt-5 leading-relaxed text-slate-600">
                        CBR Asset Finance is part of Canberra Financial Group. Contact our team to discuss how we can assist with your asset finance enquiry.
                    </p>
                @endif
            </div>
        </section>

        {{-- Process --}}
        <section class="af-dark af-contact-section">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="af-eyebrow">After You Contact Us</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">What Happens After Your Enquiry?</h2>
                </div>
                <ol class="af-about-timeline af-services-timeline mt-14">
                    @foreach ([
                        ['01', 'We Review Your Enquiry', 'We look at the information you\'ve provided so we can understand what you\'re looking to finance.'],
                        ['02', 'We Contact You', 'A team member will discuss your asset, circumstances and requirements.'],
                        ['03', 'We Explore Next Steps', 'Depending on your enquiry, relevant finance options and information requirements can be discussed.'],
                        ['04', 'You Decide How to Proceed', 'You can review the information and determine whether you\'d like to continue with the finance process.'],
                    ] as [$num, $title, $text])
                        <li class="af-about-timeline__item">
                            <span class="af-about-timeline__node" aria-hidden="true"></span>
                            <p class="font-display text-2xl text-[color:var(--af-copper)]">{{ $num }}</p>
                            <h3 class="mt-3 text-base font-semibold text-white">{{ $title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="af-contact-section bg-white">
            <div class="container-site max-w-4xl">
                <div class="text-center">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">FAQ</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Before You Get in Touch</h2>
                </div>
                <div class="mt-10 space-y-3" x-data="{ open: 0 }">
                    @foreach ($faqs as $index => $faq)
                        <div class="rounded-2xl border border-surface-200 bg-[#F8F8F5]">
                            <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" @click="open = open === {{ $index }} ? null : {{ $index }}" :aria-expanded="(open === {{ $index }}).toString()">
                                <span class="font-semibold text-navy-900">{{ $faq['q'] }}</span>
                                <svg class="h-5 w-5 shrink-0 text-[color:var(--af-copper)] transition" :class="{ 'rotate-180': open === {{ $index }} }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === {{ $index }}" x-cloak class="border-t border-surface-200 px-5 py-4 text-sm leading-relaxed text-slate-600">{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Final CTA --}}
        <section class="af-about-final">
            <div class="container-site relative z-10 py-20 text-center md:py-28">
                <p class="af-eyebrow">Your Next Move</p>
                <h2 class="mx-auto mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">Let's Start With a Conversation.</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                    Tell us what you're looking to purchase and how the asset will support your business.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="#enquiry-form" class="btn btn-primary btn-lg">Start Your Enquiry</a>
                    @if ($phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                            Call Our Team <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endsection
