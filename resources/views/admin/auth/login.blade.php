@extends('admin.layouts.guest')

@section('content')
    <div class="admin-card !border-0 !p-8 shadow-xl">
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-semibold text-navy-900">{{ __('Admin Login') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ config('app.name') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-input" required autofocus>
            </div>
            <div>
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input type="password" name="password" id="password" class="form-input" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-surface-200" @checked(old('remember'))>
                {{ __('Remember me') }}
            </label>
            <button type="submit" class="btn btn-primary w-full">{{ __('Sign In') }}</button>
        </form>
    </div>
@endsection
