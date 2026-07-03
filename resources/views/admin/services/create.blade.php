@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($service->id) ? __('Edit Service') : __('Create Service')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($service->id) ? __('Edit Service') : __('Create Service'))" />
<div class="admin-card max-w-4xl"><form method="POST" action="{{ isset($service->id) ? admin_route('services', 'update', ['service' => $service]) : admin_route('services', 'store') }}" class="space-y-5">@csrf @if(isset($service->id))@method('PUT')@endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$service->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Title') }}</label><input name="title" value="{{ old('title',$service->title) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Slug') }}</label><input name="slug" value="{{ old('slug',$service->slug) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Icon') }}</label><input name="icon" value="{{ old('icon',$service->icon) }}" class="form-input"></div>
<div><label class="form-label">{{ __('Display Order') }}</label><input type="number" name="display_order" value="{{ old('display_order',$service->display_order ?? 0) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Short Description') }}</label><textarea name="short_description" class="form-textarea" rows="2">{{ old('short_description',$service->short_description) }}</textarea></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Full Description') }}</label><textarea name="full_description" class="form-textarea" rows="6">{{ old('full_description',$service->full_description) }}</textarea></div>
</div><div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('services', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
