@extends('admin.layouts.app')
@section('page_title', 'Leads')
@section('content')
<x-admin.filter-bar :site-options="$siteOptions" :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Service') }}</th>
                <th>{{ __('Website') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Date') }}</th>
                <th class="text-right">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-surface-200">
            @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->name }}</td>
                    <td>{{ $lead->service_type ?: '—' }}</td>
                    <td>{{ config("sites.sites.{$lead->site_key}.name") ?? $lead->site_key }}</td>
                    <td>
                        <span @class([
                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                            'bg-blue-50 text-blue-700' => $lead->status->value === 'new',
                            'bg-emerald-50 text-emerald-700' => $lead->status->value === 'approved',
                            'bg-red-50 text-red-700' => $lead->status->value === 'rejected',
                            'bg-slate-100 text-slate-700' => ! in_array($lead->status->value, ['new', 'approved', 'rejected'], true),
                        ])>{{ $lead->status->value }}</span>
                    </td>
                    <td>{{ $lead->created_at->format('d M Y') }}</td>
                    <td class="text-right">
                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                            <a href="{{ route('admin.leads.show', $lead) }}" class="link-gold">{{ __('View') }}</a>
                            @if ($lead->status->value !== 'approved')
                                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-500">{{ __('Approve') }}</button>
                                </form>
                            @endif
                            @if ($lead->status->value !== 'rejected')
                                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-500">{{ __('Reject') }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500">{{ __('No leads found.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $leads->links() }}</div>
@endsection
