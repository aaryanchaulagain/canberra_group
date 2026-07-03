@extends('layouts.master')

@section('title', 'Terms of Use')
@section('meta_description', 'Terms of Use for the CBR Advisory website.')
@section('canonical', site_url('/terms'))

@section('content')
    <x-ui.page-hero
        title="Terms of Use"
        description="Terms for using the CBR Advisory website."
        :breadcrumbs="[__('Home') => site_route('home'), __('Terms of Use') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site max-w-3xl prose prose-slate">
            <p>This website provides general information about CBR Advisory services. By using this website, you agree to use the information responsibly and for lawful purposes.</p>
            <p>Content on this website may change without notice. We aim to keep information accurate and current, but we do not guarantee that all content is complete or suitable for your specific circumstances.</p>
            <p>You should seek advice from a qualified adviser before making financial, tax or business decisions based on information from this website.</p>
            <p>All website content, branding and materials are owned by or licensed to CBR Advisory unless otherwise stated.</p>
        </div>
    </section>
@endsection
