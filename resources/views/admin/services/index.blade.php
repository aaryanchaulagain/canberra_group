@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Services'))
@section('content')
<x-admin.page-header />
<div class="mb-6 flex justify-end"><a href="{{ admin_route('services', 'create') }}" class="btn btn-primary">{{ __('Add Service') }}</a></div>
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Title') }}</th><th>{{ __('Order') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($services as $service)<tr><td>{{ $service->title }}</td><td>{{ $service->display_order }}</td><td>{{ $service->status->value }}</td><td class="text-right space-x-2"><a href="{{ admin_route('services', 'edit', ['service' => $service]) }}" class="link-gold">{{ __('Edit') }}</a><form method="POST" action="{{ admin_route('services', 'destroy', ['service' => $service]) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form></td></tr>@empty<tr><td colspan="4" class="py-8 text-center text-slate-500">{{ __('No services found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $services->links() }}</div>
@endsection
