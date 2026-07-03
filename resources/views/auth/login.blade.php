@extends('layouts.auth-layout')

@section('content')
    <div class="w-full max-w-md text-center">
        <h1 class="font-display text-2xl font-semibold text-navy-900">{{ __('Sign In') }}</h1>
        <p class="mt-4 text-sm text-slate-600">
            {{ __('Public site authentication is managed through the admin portal for content managers.') }}
        </p>
        <a href="{{ route('admin.login') }}" class="btn btn-navy mt-8 inline-flex w-full justify-center">
            {{ __('Go to Admin Login') }}
        </a>
    </div>
@endsection
