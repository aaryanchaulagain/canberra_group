@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Insights'))
@section('content')
<x-admin.page-header />
<div class="mb-6 flex justify-end"><a href="{{ admin_route('insights', 'create') }}" class="btn btn-primary">{{ __('Add Insight') }}</a></div>
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Title') }}</th><th>{{ __('Published') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($articles as $article)<tr><td>{{ $article->title }}</td><td>{{ $article->published_at?->format('d M Y') }}</td><td>{{ $article->status->value }}</td><td class="text-right space-x-2"><a href="{{ admin_route('insights', 'edit', ['insight' => $article]) }}" class="link-gold">{{ __('Edit') }}</a><form method="POST" action="{{ admin_route('insights', 'destroy', ['insight' => $article]) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form></td></tr>@empty<tr><td colspan="4" class="py-8 text-center text-slate-500">{{ __('No insights found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $articles->links() }}</div>
@endsection
