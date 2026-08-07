@extends('layouts.master')

@php
    $selectedFinanceType = old('finance_type', $selectedFinanceType ?? '');
    $selectedAssetType = old('asset_type', $selectedAssetType ?? '');
    $selectedServiceSlug = old('service_slug', $selectedServiceSlug ?? '');
@endphp

@section('title', 'Get a Finance Quote | CBR Asset Finance')
@section('meta_description', 'Request a finance quote from CBR Asset Finance for vehicle, equipment, machinery or commercial asset finance options.')
@section('canonical', site_url('/quote'))

@section('content')
    <x-ui.page-hero
        title="Get a Finance Quote"
        description="Share a few details about the asset you are considering and we will be in touch to discuss suitable options."
        :breadcrumbs="[__('Home') => site_route('home'), __('Get a Finance Quote') => null]"
    />

    <section class="section-padding bg-[color:var(--af-paper)]" data-af-quote-form>
        <div class="container-site max-w-4xl">
            <x-ui.flash-messages />

            <div
                class="af-solution-card"
                x-data="afQuoteWizard({
                    assetType: @js($selectedAssetType),
                    financeType: @js($selectedFinanceType),
                })"
            >
                @if ($selectedFinanceType)
                    <div class="mb-6 rounded-2xl border border-[rgba(201,148,69,0.35)] bg-[#FBF7EF] px-5 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[color:var(--af-copper)]">Selected finance type</p>
                        <p class="mt-1 text-base font-semibold text-navy-900">{{ $selectedFinanceType }}</p>
                        <p class="mt-1 text-sm text-slate-600">This has been pre-selected from your service page. You can still adjust details below.</p>
                    </div>
                @endif

                {{-- Mobile progress --}}
                <div class="mb-6 md:hidden" x-show="!isDesktop" x-cloak>
                    <p class="text-sm font-semibold text-navy-900" x-text="progressLabel()"></p>
                    <div class="mt-3 flex gap-2" role="progressbar" :aria-valuenow="step" aria-valuemin="1" aria-valuemax="3" :aria-label="progressLabel()">
                        <template x-for="n in totalSteps" :key="n">
                            <span class="h-1.5 flex-1 rounded-full transition" :class="n <= step ? 'bg-[color:var(--af-copper)]' : 'bg-slate-200'"></span>
                        </template>
                    </div>
                    <ol class="mt-3 flex justify-between text-xs font-medium text-slate-500">
                        <li :class="step === 1 ? 'text-navy-900' : ''">Asset</li>
                        <li :class="step === 2 ? 'text-navy-900' : ''">Business</li>
                        <li :class="step === 3 ? 'text-navy-900' : ''">Contact</li>
                    </ol>
                </div>

                <form action="{{ site_route('quote.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                        <label for="hp_check">Leave blank</label>
                        <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <input type="hidden" name="finance_type" value="{{ $selectedFinanceType }}">
                    <input type="hidden" name="service_slug" value="{{ $selectedServiceSlug }}">
                    <input type="hidden" name="service_interested" value="{{ $selectedFinanceType ?: old('service_interested') }}">

                    {{-- Step 1: Asset --}}
                    <fieldset
                        class="af-quote-step space-y-5"
                        x-ref="step1"
                        x-show="isDesktop || step === 1"
                    >
                        <legend class="sr-only md:not-sr-only md:mb-1 md:block md:text-sm md:font-semibold md:uppercase md:tracking-[0.12em] md:text-[color:var(--af-copper)]">Asset details</legend>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="finance_type_display" class="form-label">Finance type</label>
                                <input
                                    id="finance_type_display"
                                    type="text"
                                    class="form-input bg-slate-50"
                                    value="{{ $selectedFinanceType ?: 'General asset finance enquiry' }}"
                                    readonly
                                    tabindex="-1"
                                >
                            </div>
                            <div>
                                <label for="asset_type" class="form-label">Asset type</label>
                                <select id="asset_type" name="asset_type" x-ref="assetType" class="form-select min-h-12" required x-model="selectedAssetType">
                                    <option value="">Select asset type</option>
                                    @foreach ($assetTypes as $type)
                                        <option value="{{ $type }}" @selected($selectedAssetType === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('asset_type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="asset_condition" class="form-label">New / Used</label>
                                <select id="asset_condition" name="asset_condition" class="form-select min-h-12">
                                    <option value="">Select</option>
                                    <option value="New" @selected(old('asset_condition') === 'New')>New</option>
                                    <option value="Used" @selected(old('asset_condition') === 'Used')>Used</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="asset_description" class="form-label">Asset description</label>
                                <input id="asset_description" name="asset_description" value="{{ old('asset_description') }}" class="form-input min-h-12" placeholder="e.g. 2024 Isuzu NPR tipper" autocomplete="off">
                            </div>
                            <div>
                                <label for="estimated_purchase_price" class="form-label">Approximate asset value (AUD)</label>
                                <input id="estimated_purchase_price" name="estimated_purchase_price" value="{{ old('estimated_purchase_price') }}" class="form-input min-h-12" placeholder="e.g. 85000" inputmode="decimal">
                            </div>
                            <div>
                                <label for="deposit_contribution" class="form-label">Deposit / contribution <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="deposit_contribution" name="deposit_contribution" value="{{ old('deposit_contribution') }}" class="form-input min-h-12">
                            </div>
                        </div>

                        <div class="flex justify-end md:hidden">
                            <button type="button" class="btn btn-primary min-h-14 w-full justify-center" @click="next()">Continue</button>
                        </div>
                    </fieldset>

                    {{-- Step 2: Business --}}
                    <fieldset
                        class="af-quote-step space-y-5"
                        x-ref="step2"
                        x-show="isDesktop || step === 2"
                    >
                        <legend class="sr-only md:not-sr-only md:mb-1 md:block md:text-sm md:font-semibold md:uppercase md:tracking-[0.12em] md:text-[color:var(--af-copper)]">Business details</legend>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="business_name" class="form-label">Business name</label>
                                <input id="business_name" name="business_name" value="{{ old('business_name') }}" class="form-input min-h-12" autocomplete="organization">
                            </div>
                            <div>
                                <label for="abn" class="form-label">ABN <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="abn" name="abn" value="{{ old('abn') }}" class="form-input min-h-12">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="business_trading_time" class="form-label">Business trading time <span class="font-normal text-slate-500">(optional)</span></label>
                                <select id="business_trading_time" name="business_trading_time" class="form-select min-h-12">
                                    <option value="">Select</option>
                                    @foreach (['Not yet trading', 'Under 12 months', '1–2 years', '2–5 years', '5+ years'] as $option)
                                        <option value="{{ $option }}" @selected(old('business_trading_time') === $option)>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-3 md:hidden">
                            <button type="button" class="btn btn-secondary min-h-14 flex-1 justify-center" @click="prev()">Back</button>
                            <button type="button" class="btn btn-primary min-h-14 flex-1 justify-center" @click="next()">Continue</button>
                        </div>
                    </fieldset>

                    {{-- Step 3: Contact --}}
                    <fieldset
                        class="af-quote-step space-y-5"
                        x-ref="step3"
                        x-show="isDesktop || step === 3"
                    >
                        <legend class="sr-only md:not-sr-only md:mb-1 md:block md:text-sm md:font-semibold md:uppercase md:tracking-[0.12em] md:text-[color:var(--af-copper)]">Contact details</legend>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="first_name" class="form-label">First name</label>
                                <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="form-input min-h-12" required autocomplete="given-name">
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="last_name" class="form-label">Last name</label>
                                <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-input min-h-12" required autocomplete="family-name">
                            </div>
                            <div>
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input min-h-12" required autocomplete="email">
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="form-label">Phone</label>
                                <input id="phone" name="phone" value="{{ old('phone') }}" class="form-input min-h-12" autocomplete="tel">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="preferred_contact_method" class="form-label">Preferred contact method</label>
                                <select id="preferred_contact_method" name="preferred_contact_method" class="form-select min-h-12">
                                    <option value="">Select</option>
                                    @foreach (['Phone', 'Email', 'Either'] as $method)
                                        <option value="{{ $method }}" @selected(old('preferred_contact_method') === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="form-label">Message</label>
                            <textarea id="message" name="message" rows="5" class="form-textarea" required placeholder="Tell us about the asset, supplier and timing if known.">{{ old('message', $selectedFinanceType ? 'I am enquiring about '.$selectedFinanceType.'.' : '') }}</textarea>
                            @error('message')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <label class="flex items-start gap-3 text-sm text-slate-600">
                            <input type="checkbox" name="privacy_consent" value="1" class="mt-1 h-5 w-5" @checked(old('privacy_consent')) required>
                            <span>By submitting this form, you agree that CBR Asset Finance may contact you regarding your enquiry. Please refer to our <a href="{{ site_route('privacy-policy') }}" class="underline">Privacy Policy</a> for information about how personal information is handled.</span>
                        </label>
                        @error('privacy_consent')<p class="form-error">{{ $message }}</p>@enderror

                        <div class="flex flex-col gap-3 md:block">
                            <button type="button" class="btn btn-secondary min-h-14 w-full justify-center md:hidden" @click="prev()">Back</button>
                            <button type="submit" class="btn btn-primary min-h-14 w-full justify-center md:w-auto">Discuss My Finance Options</button>
                        </div>
                    </fieldset>
                </form>
            </div>

            <p class="mt-6 text-xs leading-relaxed text-slate-500">
                {{ config('cbr-asset-finance.compliance.disclaimer') }}
            </p>
        </div>
    </section>
@endsection
