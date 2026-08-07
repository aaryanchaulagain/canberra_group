@extends('admin.layouts.app')
@section('page_title', 'Lead Details')
@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="admin-card lg:col-span-2 space-y-4">
        <h2 class="text-lg font-semibold">{{ $lead->name }}</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">{{ __('Email') }}</dt><dd>{{ $lead->email }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Phone') }}</dt><dd>{{ $lead->phone ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Service Type') }}</dt><dd>{{ $lead->service_type ?: '—' }}</dd></div>
            @if ($lead->loan_purpose)<div><dt class="text-slate-500">{{ __('Loan Purpose') }}</dt><dd>{{ $lead->loan_purpose }}</dd></div>@endif
            @if ($lead->employment_type)<div><dt class="text-slate-500">{{ __('Employment Type') }}</dt><dd>{{ $lead->employment_type }}</dd></div>@endif
            @if ($lead->property_price)<div><dt class="text-slate-500">{{ __('Property Price') }}</dt><dd>{{ $lead->property_price }}</dd></div>@endif
            @if ($lead->deposit_amount)<div><dt class="text-slate-500">{{ __('Deposit Amount') }}</dt><dd>{{ $lead->deposit_amount }}</dd></div>@endif
            <div><dt class="text-slate-500">{{ __('Website') }}</dt><dd>{{ config("sites.sites.{$lead->site_key}.name") ?? $lead->site_key }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Status') }}</dt><dd class="capitalize">{{ $lead->status->value }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">{{ __('Message') }}</dt><dd class="mt-1 whitespace-pre-wrap">{{ $lead->message ?: '—' }}</dd></div>
        </dl>
    </div>
    <div class="admin-card space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <form method="POST" action="{{ route('admin.leads.update', $lead) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="btn w-full bg-emerald-600 text-white hover:bg-emerald-500" @disabled($lead->status->value === 'approved')>{{ __('Approve') }}</button>
            </form>
            <form method="POST" action="{{ route('admin.leads.update', $lead) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="btn w-full bg-red-600 text-white hover:bg-red-500" @disabled($lead->status->value === 'rejected')>{{ __('Reject') }}</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <label class="form-label">{{ __('Status') }}</label>
            <select name="status" class="form-select">
                @foreach($statusOptions as $s)
                    <option value="{{ $s->value }}" @selected($lead->status === $s)>{{ ucfirst($s->value) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary w-full">{{ __('Update Status') }}</button>
        </form>

        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('{{ __('Delete?') }}')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline w-full text-red-600">{{ __('Delete') }}</button>
        </form>
        <a href="{{ route('admin.leads.index') }}" class="btn btn-outline block w-full text-center">{{ __('Back') }}</a>
    </div>
</div>
@endsection
