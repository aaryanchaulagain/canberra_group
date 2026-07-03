@extends('layouts.master')

@section('title', 'About Us')
@section('meta_description', 'About CBR Advisory — licensed financial planning and wealth advisory services.')

@section('content')
    <x-ui.page-hero
        title="About CBR Advisory"
        description="We deliver clear, compliant financial advice that puts your goals at the centre of every recommendation."
        :breadcrumbs="[__('Home') => site_route('home'), __('About') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-12 lg:grid-cols-2">
                <div class="prose prose-slate max-w-none">
                    <p class="text-lg text-slate-700">
                        CBR Advisory is the wealth and planning division of Canberra Financial Group. Our advisers take time to
                        understand your complete financial picture before recommending strategies for growth and protection.
                    </p>
                    <p class="text-slate-600">
                        From first-time investors to pre-retirees, we provide ongoing support and regular reviews to keep your plan on track.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    @foreach (['Licensed Advisers', 'Goal-Based Planning', 'Ongoing Reviews', 'Group Backing'] as $item)
                        <div class="card-premium flex items-center justify-center p-4 text-center text-sm font-semibold text-navy-900">
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-ui.cta title="Schedule a Consultation" :button-url="site_route('contact')" />
@endsection
