@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Contact Message'))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.__('Contact Message')" />
<div class="grid gap-6 lg:grid-cols-3">
    <div class="admin-card lg:col-span-2 space-y-4">
        <h2 class="text-lg font-semibold">{{ $contact->subject ?: __('Contact Message') }}</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">{{ __('Name') }}</dt><dd>{{ $contact->name }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Email') }}</dt><dd>{{ $contact->email }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Phone') }}</dt><dd>{{ $contact->phone ?: '—' }}</dd></div>
            <div>
                <dt class="text-slate-500">{{ __('Status') }}</dt>
                <dd class="capitalize">{{ $contact->status->value }}</dd>
            </div>
            <div class="sm:col-span-2"><dt class="text-slate-500">{{ __('Message') }}</dt><dd class="mt-1 whitespace-pre-wrap">{{ $contact->message }}</dd></div>
        </dl>
    </div>
    <div class="admin-card space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <form method="POST" action="{{ admin_route('contacts', 'update', ['contact' => $contact]) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="btn w-full bg-emerald-600 text-white hover:bg-emerald-500" @disabled($contact->status->value === 'approved')>{{ __('Approve') }}</button>
            </form>
            <form method="POST" action="{{ admin_route('contacts', 'update', ['contact' => $contact]) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="btn w-full bg-red-600 text-white hover:bg-red-500" @disabled($contact->status->value === 'rejected')>{{ __('Reject') }}</button>
            </form>
        </div>

        <form method="POST" action="{{ admin_route('contacts', 'update', ['contact' => $contact]) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <label class="form-label">{{ __('Status') }}</label>
            <select name="status" class="form-select">
                @foreach($statusOptions as $s)
                    <option value="{{ $s->value }}" @selected($contact->status === $s)>{{ ucfirst($s->value) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary w-full">{{ __('Update Status') }}</button>
        </form>

        <form method="POST" action="{{ admin_route('contacts', 'destroy', ['contact' => $contact]) }}" onsubmit="return confirm('{{ __('Delete?') }}')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline w-full text-red-600">{{ __('Delete') }}</button>
        </form>
        <a href="{{ admin_route('contacts', 'index') }}" class="btn btn-outline block w-full text-center">{{ __('Back') }}</a>
    </div>
</div>
@endsection
