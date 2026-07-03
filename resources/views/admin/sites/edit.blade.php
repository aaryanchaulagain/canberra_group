@extends('admin.layouts.app')

@section('page_title', 'Edit Site')

@section('content')
    @include('admin.sites._form', [
        'action' => route('admin.sites.update', $site),
        'method' => 'PUT',
        'site' => $site,
        'statusOptions' => \App\Enums\SiteStatus::cases(),
    ])
@endsection
