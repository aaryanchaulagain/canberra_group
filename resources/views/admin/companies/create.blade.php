@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($company->id) ? __('Edit Company') : __('Create Company')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($company->id) ? __('Edit Company') : __('Create Company'))" />
<div class="admin-card max-w-4xl"><form method="POST" action="{{ isset($company->id)?admin_route('companies', 'update', ['company' => $company]):admin_route('companies', 'store') }}" enctype="multipart/form-data" class="space-y-5">@csrf @if(isset($company->id))@method('PUT')@endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$company->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Name') }}</label><input name="name" value="{{ old('name',$company->name) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Slug') }}</label><input name="slug" value="{{ old('slug',$company->slug) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Display Order') }}</label><input type="number" name="display_order" value="{{ old('display_order',$company->display_order ?? 0) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Website URL') }}</label><input name="url" value="{{ old('url',$company->url) }}" class="form-input" placeholder="https://"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Logo') }}</label><input type="file" name="logo" accept="image/*" class="form-input">@if($company->logo)<p class="mt-1 text-xs text-slate-500">{{ $company->logo }}</p>@endif</div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Short Description') }}</label><textarea name="description" class="form-textarea" rows="2">{{ old('description',$company->description) }}</textarea></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Full Content') }}</label><textarea name="content" class="form-textarea" rows="6">{{ old('content',$company->content) }}</textarea></div>
</div><div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('companies', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
