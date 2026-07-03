@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($article->id) ? __('Edit Insight') : __('Create Insight')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($article->id) ? __('Edit Insight') : __('Create Insight'))" />
<div class="admin-card max-w-4xl"><form method="POST" action="{{ isset($article->id)?admin_route('insights', 'update', ['insight' => $article]):admin_route('insights', 'store') }}" enctype="multipart/form-data" class="space-y-5">@csrf @if(isset($article->id))@method('PUT')@endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$article->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Title') }}</label><input name="title" value="{{ old('title',$article->title) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Slug') }}</label><input name="slug" value="{{ old('slug',$article->slug) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Published At') }}</label><input type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="form-input"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Image') }}</label><input type="file" name="image" accept="image/*" class="form-input">@if($article->image)<p class="mt-1 text-xs text-slate-500">{{ $article->image }}</p>@endif</div>
<div><label class="form-label">{{ __('Category') }}</label><input name="category" value="{{ old('category',$article->category) }}" class="form-input" placeholder="tax-insights"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Excerpt') }}</label><textarea name="excerpt" class="form-textarea" rows="2">{{ old('excerpt',$article->excerpt) }}</textarea></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Content') }}</label><textarea name="content" class="form-textarea" rows="8">{{ old('content',$article->content) }}</textarea></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Meta Title') }}</label><input name="meta_title" value="{{ old('meta_title',$article->meta_title) }}" class="form-input"></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Meta Description') }}</label><textarea name="meta_description" class="form-textarea" rows="2">{{ old('meta_description',$article->meta_description) }}</textarea></div>
</div><div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('insights', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
