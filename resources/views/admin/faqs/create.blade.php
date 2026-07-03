@extends('admin.layouts.app')
@section('page_title', ($adminSiteName ?? '').' / '.(isset($faq->id) ? __('Edit FAQ') : __('Create FAQ')))
@section('content')
<x-admin.page-header :title="($adminSiteName ?? '').' / '.(isset($faq->id) ? __('Edit FAQ') : __('Create FAQ'))" />
<div class="admin-card max-w-3xl"><form method="POST" action="{{ isset($faq->id)?admin_route('faqs', 'update', ['faq' => $faq]):admin_route('faqs', 'store') }}" class="space-y-5">@csrf @if(isset($faq->id))@method('PUT')@endif
<input type="hidden" name="site_key" value="{{ $adminSiteKey }}">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="form-label">{{ __('Status') }}</label><select name="status" class="form-select" required>@foreach($statusOptions as $s)<option value="{{ $s->value }}" @selected(old('status',$faq->status?->value)===$s->value)>{{ $s->value }}</option>@endforeach</select></div>
<div><label class="form-label">{{ __('Display Order') }}</label><input type="number" name="display_order" value="{{ old('display_order',$faq->display_order ?? 0) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Question') }}</label><input name="question" value="{{ old('question',$faq->question) }}" class="form-input" required></div>
<div class="sm:col-span-2"><label class="form-label">{{ __('Answer') }}</label><textarea name="answer" class="form-textarea" rows="4" required>{{ old('answer',$faq->answer) }}</textarea></div>
</div><div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ admin_route('faqs', 'index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
