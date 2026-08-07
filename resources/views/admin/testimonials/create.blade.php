@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($testimonial->id) ? __('Edit Testimonial') : __('Create Testimonial')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($testimonial->id) ? __('Edit Testimonial') : __('Create Testimonial'))" />
<div class="admin-card max-w-3xl">
    <form method="POST" action="{{ isset($testimonial->id)?admin_route('testimonials', 'update', ['testimonial' => $testimonial]):admin_route('testimonials', 'store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if(isset($testimonial->id))@method('PUT')@endif
        <input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="form-label">{{ __('Status') }}</label>
                <select name="status" class="form-select" required>
                    @foreach($statusOptions as $s)
                        <option value="{{ $s->value }}" @selected(old('status',$testimonial->status?->value)===$s->value)>{{ $s->value }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-slate-500">{{ __('Only published testimonials appear on the website.') }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('Display Order') }}</label>
                <input type="number" min="0" name="display_order" value="{{ old('display_order', $testimonial->display_order ?? 0) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('Name') }}</label>
                <input name="name" value="{{ old('name',$testimonial->name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">{{ __('Rating') }} <span class="font-normal text-slate-500">(optional)</span></label>
                <input type="number" min="1" max="5" name="rating" value="{{ old('rating',$testimonial->rating) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('Position') }}</label>
                <input name="position" value="{{ old('position',$testimonial->position) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('Company') }}</label>
                <input name="company" value="{{ old('company',$testimonial->company) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('Photo') }}</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-input">
                @if($testimonial->image)<p class="mt-1 text-xs text-slate-500">{{ $testimonial->image }}</p>@endif
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('Review') }}</label>
                <textarea name="review" class="form-textarea" rows="4" required>{{ old('review',$testimonial->review) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $testimonial->is_featured))>
                    {{ __('Featured on homepage') }}
                </label>
            </div>
        </div>
        <div class="flex gap-3">
            <button class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ admin_route('testimonials', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a>
        </div>
    </form>
</div>
@endsection
