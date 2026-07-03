@extends('admin.layouts.app')
@section('page_title', 'Leads')
@section('content')
<x-admin.filter-bar :site-options="$siteOptions" :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Service') }}</th><th>{{ __('Site') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($leads as $lead)<tr><td>{{ $lead->name }}</td><td>{{ $lead->service_type ?: '—' }}</td><td>{{ $lead->site_key }}</td><td>{{ $lead->status->value }}</td><td>{{ $lead->created_at->format('d M Y') }}</td><td class="text-right"><a href="{{ route('admin.leads.show',$lead) }}" class="link-gold">{{ __('View') }}</a></td></tr>@empty<tr><td colspan="6" class="py-8 text-center text-slate-500">{{ __('No leads found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $leads->links() }}</div>
@endsection
