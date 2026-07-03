@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Pages'))
@section('content')
<x-admin.page-header />
<div class="mb-6 flex justify-end"><a href="{{ admin_route('pages', 'create') }}" class="btn btn-primary">{{ __('Add Page') }}</a></div>
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0">
<table class="admin-table">
<thead><tr><th>{{ __('Title') }}</th><th>{{ __('Slug') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
<tbody class="divide-y divide-surface-200">
@forelse ($pages as $page)
<tr>
<td>{{ $page->title }}</td>
<td>{{ $page->slug }}</td>
<td><span class="admin-badge bg-surface-100">{{ $page->status->value }}</span></td>
<td class="text-right space-x-2">
<a href="{{ admin_route('pages', 'edit', ['page' => $page]) }}" class="link-gold">{{ __('Edit') }}</a>
<form method="POST" action="{{ admin_route('pages', 'destroy', ['page' => $page]) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form>
</td>
</tr>
@empty
<tr><td colspan="4" class="py-8 text-center text-slate-500">{{ __('No pages found.') }}</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="mt-4">{{ $pages->links() }}</div>
@endsection
