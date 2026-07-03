@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($page->id) ? __('Edit Page') : __('Create Page')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($page->id) ? __('Edit Page') : __('Create Page'))" />
<div class="admin-card max-w-4xl">
<form method="POST" action="{{ isset($page->id) ? admin_route('pages', 'update', ['page' => $page]) : admin_route('pages', 'store') }}" class="space-y-5">
@csrf @if(isset($page->id)) @method('PUT') @endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$page->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Title') }}</label><input name="title" value="{{ old('title',$page->title) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Slug') }}</label><input name="slug" value="{{ old('slug',$page->slug) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Meta Title') }}</label><input name="meta_title" value="{{ old('meta_title',$page->meta_title) }}" class="form-input"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Meta Description') }}</label><textarea name="meta_description" class="form-textarea" rows="2">{{ old('meta_description',$page->meta_description) }}</textarea></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Content') }}</label><textarea name="content" class="form-textarea" rows="8">{{ old('content',$page->content) }}</textarea></div>
</div>
<div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('pages', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div>
</form>
</div>
@endsection
