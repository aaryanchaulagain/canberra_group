@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($teamMember->id) ? __('Edit Team Member') : __('Create Team Member')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($teamMember->id) ? __('Edit Team Member') : __('Create Team Member'))" />
<div class="admin-card max-w-4xl"><form method="POST" action="{{ isset($teamMember->id)?admin_route('team', 'update', ['team_member' => $teamMember]):admin_route('team', 'store') }}" enctype="multipart/form-data" class="space-y-5">@csrf @if(isset($teamMember->id))@method('PUT')@endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$teamMember->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Name') }}</label><input name="name" value="{{ old('name',$teamMember->name) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Slug') }}</label><input name="slug" value="{{ old('slug',$teamMember->slug) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Display Order') }}</label><input type="number" name="display_order" value="{{ old('display_order',$teamMember->display_order ?? 0) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Position') }}</label><input name="position" value="{{ old('position',$teamMember->position) }}" class="form-input"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Photo') }}</label><input type="file" name="image" accept="image/*" class="form-input">@if($teamMember->image)<p class="mt-1 text-xs text-slate-500">{{ $teamMember->image }}</p>@endif</div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Bio') }}</label><textarea name="bio" class="form-textarea" rows="6">{{ old('bio',$teamMember->bio) }}</textarea></div>
</div><div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('team', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
