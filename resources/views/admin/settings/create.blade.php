@extends('admin.layouts.app')
@section('page_title', isset($setting->id) ? 'Edit Setting' : 'Create Setting')
@section('content')
<div class="admin-card max-w-2xl"><form method="POST" action="{{ isset($setting->id)?route('admin.settings.update',$setting):route('admin.settings.store') }}" class="space-y-5">@csrf @if(isset($setting->id))@method('PUT')@endif
<div><label class="form-label">{{ __('Site') }}</label><select name="site_key" class="form-select" required>@foreach($siteOptions as $k=>$v)<option value="{{ $k }}" @selected(old('site_key',$setting->site_key)===$k)>{{ $v }}</option>@endforeach</select></div>
<div><label class="form-label">{{ __('Key') }}</label><input name="key" value="{{ old('key',$setting->key) }}" class="form-input" required></div>
<div><label class="form-label">{{ __('Value') }}</label><textarea name="value" class="form-textarea" rows="4">{{ old('value',$setting->value) }}</textarea></div>
<div class="flex gap-3"><button class="btn btn-primary">{{ __('Save') }}</button><a href="{{ route('admin.settings.index') }}" class="btn btn-outline">{{ __('Cancel') }}</a></div></form></div>
@endsection
