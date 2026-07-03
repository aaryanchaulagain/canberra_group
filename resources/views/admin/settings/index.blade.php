@extends('admin.layouts.app')
@section('page_title', 'Settings')
@section('content')
<div class="mb-6 flex justify-end"><a href="{{ route('admin.settings.create') }}" class="btn btn-primary">{{ __('Add Setting') }}</a></div>
<x-admin.filter-bar :site-options="$siteOptions" :status-options="[]" :show-status="false" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Site') }}</th><th>{{ __('Key') }}</th><th>{{ __('Value') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($settings as $setting)<tr><td>{{ $setting->site_key }}</td><td>{{ $setting->key }}</td><td>{{ Str::limit($setting->value, 80) }}</td><td class="text-right space-x-2"><a href="{{ route('admin.settings.edit',$setting) }}" class="link-gold">{{ __('Edit') }}</a><form method="POST" action="{{ route('admin.settings.destroy',$setting) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form></td></tr>@empty<tr><td colspan="4" class="py-8 text-center text-slate-500">{{ __('No settings found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $settings->links() }}</div>
@endsection
