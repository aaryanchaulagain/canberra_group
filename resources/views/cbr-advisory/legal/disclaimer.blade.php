@extends('layouts.master')

@section('title', 'Disclaimer')
@section('meta_description', 'General information disclaimer for CBR Advisory.')
@section('canonical', site_url('/disclaimer'))

@section('content')
    <x-ui.page-hero
        title="Disclaimer"
        description="Important information about the content on this website."
        :breadcrumbs="[__('Home') => site_route('home'), __('Disclaimer') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site max-w-3xl prose prose-slate">
            <p>The information on this website is general in nature and does not consider your personal or business circumstances. Please speak with a qualified adviser before making financial, tax or business decisions.</p>
            <p>CBR Advisory does not guarantee tax savings, profit growth, finance approval, ATO outcomes or any specific business result. Outcomes depend on your circumstances, records, decisions and external factors.</p>
            <p>Nothing on this website is intended to be financial product advice or investment advice. If you require advice in those areas, please speak with an appropriately licensed professional.</p>
            <p>Any examples or resources are provided for general education only and should not be relied on as a substitute for professional advice.</p>
        </div>
    </section>
@endsection
