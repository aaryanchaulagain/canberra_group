@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Contacts'))
@section('content')
<x-admin.page-header />
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($contacts as $contact)<tr><td>{{ $contact->name }}</td><td>{{ $contact->email }}</td><td>{{ $contact->status->value }}</td><td>{{ $contact->created_at->format('d M Y') }}</td><td class="text-right"><a href="{{ admin_route('contacts', 'show', ['contact' => $contact]) }}" class="link-gold">{{ __('View') }}</a></td></tr>@empty<tr><td colspan="5" class="py-8 text-center text-slate-500">{{ __('No contacts found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $contacts->links() }}</div>
@endsection
