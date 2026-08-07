@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Contact Message'))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.__('Contact Message')" />
<div class="grid gap-6 lg:grid-cols-3">
    <div class="admin-card lg:col-span-2 space-y-4">
        <h2 class="text-lg font-semibold">{{ $contact->subject ?: __('Contact Message') }}</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">{{ __('Source Website') }}</dt><dd>{{ $contact->websiteLabel() }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Source Domain') }}</dt><dd>{{ $contact->source_host ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Name') }}</dt><dd>{{ $contact->name }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Email') }}</dt><dd>{{ $contact->email }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Phone') }}</dt><dd>{{ $contact->phone ?: '—' }}</dd></div>
            <div>
                <dt class="text-slate-500">{{ __('Status') }}</dt>
                <dd class="capitalize">{{ $contact->status->value }}</dd>
            </div>
            <div><dt class="text-slate-500">{{ __('Submitted') }}</dt><dd>{{ $contact->created_at?->format('d M Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Reviewed') }}</dt><dd>{{ $contact->reviewed_at?->format('d M Y H:i') ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Notification Sent To') }}</dt><dd>{{ $contact->notification_recipient ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">{{ __('Notification Status') }}</dt><dd class="capitalize">{{ $contact->notification_status ?: '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">{{ __('Message') }}</dt><dd class="mt-1 whitespace-pre-wrap">{{ $contact->message }}</dd></div>
            @if ($contact->admin_notes)
                <div class="sm:col-span-2"><dt class="text-slate-500">{{ __('Admin Notes') }}</dt><dd class="mt-1 whitespace-pre-wrap">{{ $contact->admin_notes }}</dd></div>
            @endif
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
            <label class="form-label">{{ __('Admin Note') }}</label>
            <textarea name="admin_notes" rows="4" class="form-textarea" placeholder="{{ __('Optional internal note') }}">{{ old('admin_notes', $contact->admin_notes) }}</textarea>
            <button class="btn btn-primary w-full">{{ __('Update Status') }}</button>
        </form>

        <form method="POST" action="{{ admin_route('contacts', 'destroy', ['contact' => $contact]) }}" onsubmit="return confirm('{{ __('Delete this enquiry permanently?') }}')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline w-full text-red-600">{{ __('Delete') }}</button>
        </form>
        <a href="{{ admin_route('contacts', 'index') }}" class="btn btn-outline block w-full text-center">{{ __('Back') }}</a>
    </div>
</div>
@endsection
