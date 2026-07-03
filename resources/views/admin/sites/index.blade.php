@php use App\Enums\SiteStatus; @endphp

@extends('admin.layouts.app')

@section('page_title', 'Sites')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-slate-500">{{ __('Manage all registered sites.') }}</p>
        <a href="{{ route('admin.sites.create') }}" class="btn btn-primary">{{ __('Add Site') }}</a>
    </div>

    <x-admin.filter-bar :site-options="[]" :status-options="SiteStatus::cases()" :show-status="true" />

    <div class="admin-card overflow-hidden !p-0">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('Key') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Domain') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                @forelse ($sites as $site)
                    <tr>
                        <td class="font-medium">{{ $site->site_key }}</td>
                        <td>{{ $site->name }}</td>
                        <td>{{ $site->domain ?: $site->subdomain ?: '—' }}</td>
                        <td><span class="admin-badge bg-surface-100">{{ $site->status->value }}</span></td>
                        <td class="text-right space-x-2">
                            <a href="{{ route('admin.sites.edit', $site) }}" class="link-gold">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.sites.destroy', $site) }}" class="inline" onsubmit="return confirm('{{ __('Delete this site?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-500">{{ __('No sites found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $sites->links() }}</div>
@endsection
