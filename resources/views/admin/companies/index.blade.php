@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Companies'))
@section('content')
<x-admin.page-header />
<div class="mb-6 flex justify-end"><a href="{{ admin_route('companies', 'create') }}" class="btn btn-primary">{{ __('Add Company') }}</a></div>
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Order') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($companies as $company)<tr><td>{{ $company->name }}</td><td>{{ $company->display_order }}</td><td>{{ $company->status->value }}</td><td class="text-right space-x-2"><a href="{{ admin_route('companies', 'edit', ['company' => $company]) }}" class="link-gold">{{ __('Edit') }}</a><form method="POST" action="{{ admin_route('companies', 'destroy', ['company' => $company]) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form></td></tr>@empty<tr><td colspan="4" class="py-8 text-center text-slate-500">{{ __('No companies found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $companies->links() }}</div>
@endsection
