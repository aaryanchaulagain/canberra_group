@extends('admin.layouts.app')

@section('page_title', 'Create Site')

@section('content')
    @include('admin.sites._form', [
        'action' => route('admin.sites.store'),
        'method' => 'POST',
        'site' => $site,
        'statusOptions' => \App\Enums\SiteStatus::cases(),
    ])
@endsection
