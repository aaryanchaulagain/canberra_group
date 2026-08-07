@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Contacts'))
@section('content')
<x-admin.page-header />
<x-admin.filter-bar :site-options="$siteOptions" :status-options="$statusOptions" :scoped-to-site="false" />
<div class="admin-card overflow-hidden !p-0">
    <table class="admin-table">
        <thead>
            <tr>
                <th>{{ __('Website') }}</th>
                <th>{{ __('Customer') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Phone') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Submitted') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-right">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-surface-200">
            @forelse($contacts as $contact)
                @php
                    $contactSiteSlug = admin_slug_for_site_key($contact->site_key) ?? $adminSiteSlug;
                @endphp
                <tr>
                    <td>{{ $contact->websiteLabel() }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->phone ?: '—' }}</td>
                    <td>{{ $contact->subject ?: __('General enquiry') }}</td>
                    <td>{{ $contact->created_at->format('d M Y') }}</td>
                    <td>
                        <span @class([
                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                            'bg-blue-50 text-blue-700' => $contact->status->value === 'new',
                            'bg-emerald-50 text-emerald-700' => $contact->status->value === 'approved',
                            'bg-red-50 text-red-700' => $contact->status->value === 'rejected',
                            'bg-slate-100 text-slate-700' => ! in_array($contact->status->value, ['new', 'approved', 'rejected'], true),
                        ])>{{ $contact->status->value }}</span>
                    </td>
                    <td class="text-right">
                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                            <a href="{{ admin_route('contacts', 'show', ['contact' => $contact], $contactSiteSlug) }}" class="link-gold">{{ __('View') }}</a>
                            @if ($contact->status->value !== 'approved')
                                <form method="POST" action="{{ admin_route('contacts', 'update', ['contact' => $contact], $contactSiteSlug) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-500">{{ __('Approve') }}</button>
                                </form>
                            @endif
                            @if ($contact->status->value !== 'rejected')
                                <form method="POST" action="{{ admin_route('contacts', 'update', ['contact' => $contact], $contactSiteSlug) }}" class="inline">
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
                    <td colspan="8" class="py-8 text-center text-slate-500">{{ __('No contacts found.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $contacts->links() }}</div>
@endsection
