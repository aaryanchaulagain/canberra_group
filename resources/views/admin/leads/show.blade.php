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
<div><dt class="text-slate-500">{{ __('Site') }}</dt><dd>{{ $lead->site_key }}</dd></div>
<div class="sm:col-span-2"><dt class="text-slate-500">{{ __('Message') }}</dt><dd class="mt-1 whitespace-pre-wrap">{{ $lead->message ?: '—' }}</dd></div>
</dl>
</div>
<div class="admin-card">
<form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="space-y-4">@csrf @method('PUT')
<label class="form-label">{{ __('Status') }}</label>
<select name="status" class="form-select">@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected($lead->status===$s)>{{ ucfirst($s->value) }}</option>@endforeach</select>
<button class="btn btn-primary w-full">{{ __('Update Status') }}</button>
</form>
<form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" class="mt-4" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="btn btn-outline w-full text-red-600">{{ __('Delete') }}</button></form>
<a href="{{ route('admin.leads.index') }}" class="btn btn-outline mt-4 block w-full text-center">{{ __('Back') }}</a>
</div>
</div>
@endsection
