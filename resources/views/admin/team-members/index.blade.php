@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.__('Team'))
@section('content')
<x-admin.page-header />
<div class="mb-6 flex justify-end"><a href="{{ admin_route('team', 'create') }}" class="btn btn-primary">{{ __('Add Team Member') }}</a></div>
<x-admin.filter-bar :status-options="$statusOptions" />
<div class="admin-card overflow-hidden !p-0"><table class="admin-table"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Position') }}</th><th>{{ __('Order') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody class="divide-y divide-surface-200">
@forelse($teamMembers as $member)<tr><td>{{ $member->name }}</td><td>{{ $member->position }}</td><td>{{ $member->display_order }}</td><td>{{ $member->status->value }}</td><td class="text-right space-x-2"><a href="{{ admin_route('team', 'edit', ['team_member' => $member]) }}" class="link-gold">{{ __('Edit') }}</a><form method="POST" action="{{ admin_route('team', 'destroy', ['team_member' => $member]) }}" class="inline" onsubmit="return confirm('{{ __('Delete?') }}')">@csrf @method('DELETE')<button class="text-red-600">{{ __('Delete') }}</button></form></td></tr>@empty<tr><td colspan="5" class="py-8 text-center text-slate-500">{{ __('No team members found.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $teamMembers->links() }}</div>
@endsection
