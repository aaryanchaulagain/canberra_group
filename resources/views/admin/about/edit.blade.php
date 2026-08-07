@extends('admin.layouts.app')

@section('page_title', ($adminSiteName ?? '').' / '.__('About & CEO'))
@section('content')
    <x-admin.page-header :title="($adminSiteName ?? '').' / '.__('About & CEO')" />

    <form method="POST" action="{{ route('admin.site.about.update', ['siteSlug' => $adminSiteSlug]) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ tab: 'about' }">
        @csrf
        @method('PUT')

        <div class="flex gap-2 border-b border-surface-200">
            <button type="button" class="px-4 py-2 text-sm font-semibold" :class="tab === 'about' ? 'border-b-2 border-gold-500 text-navy-900' : 'text-slate-500'" @click="tab = 'about'">{{ __('About Page') }}</button>
            <button type="button" class="px-4 py-2 text-sm font-semibold" :class="tab === 'ceo' ? 'border-b-2 border-gold-500 text-navy-900' : 'text-slate-500'" @click="tab = 'ceo'">{{ __('CEO Profile') }}</button>
        </div>

        <div class="admin-card max-w-4xl space-y-5" x-show="tab === 'about'">
            <div>
                <label class="form-label" for="about_hero_eyebrow">{{ __('Hero Eyebrow') }}</label>
                <input id="about_hero_eyebrow" name="about_hero_eyebrow" class="form-input" value="{{ old('about_hero_eyebrow', $settings['about_hero_eyebrow'] ?? '') }}">
            </div>
            <div>
                <label class="form-label" for="about_hero_title">{{ __('Hero Heading') }}</label>
                <input id="about_hero_title" name="about_hero_title" class="form-input" value="{{ old('about_hero_title', $settings['about_hero_title'] ?? '') }}">
            </div>
            <div>
                <label class="form-label" for="about_hero_description">{{ __('Hero Description') }}</label>
                <textarea id="about_hero_description" name="about_hero_description" rows="4" class="form-textarea">{{ old('about_hero_description', $settings['about_hero_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label" for="about_approach_title">{{ __('Our Approach Heading') }}</label>
                <input id="about_approach_title" name="about_approach_title" class="form-input" value="{{ old('about_approach_title', $settings['about_approach_title'] ?? '') }}">
            </div>
            <div>
                <label class="form-label" for="about_approach_content">{{ __('Our Approach Content') }}</label>
                <textarea id="about_approach_content" name="about_approach_content" rows="6" class="form-textarea">{{ old('about_approach_content', $settings['about_approach_content'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label" for="about_commitment_title">{{ __('Our Commitment Heading') }}</label>
                <input id="about_commitment_title" name="about_commitment_title" class="form-input" value="{{ old('about_commitment_title', $settings['about_commitment_title'] ?? '') }}">
            </div>
            <div>
                <label class="form-label" for="about_commitment_content">{{ __('Our Commitment Content') }}</label>
                <textarea id="about_commitment_content" name="about_commitment_content" rows="6" class="form-textarea">{{ old('about_commitment_content', $settings['about_commitment_content'] ?? '') }}</textarea>
            </div>
        </div>

        <div class="admin-card max-w-4xl space-y-5" x-show="tab === 'ceo'" x-cloak>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="form-label" for="ceo_name">{{ __('CEO Full Name') }}</label>
                    <input id="ceo_name" name="ceo_name" class="form-input" value="{{ old('ceo_name', $settings['ceo_name'] ?? ($defaults['name'] ?? '')) }}">
                    <p class="mt-1.5 text-xs text-slate-500">{{ __('Leave blank to hide the named CEO section on the public site.') }}</p>
                </div>
                <div>
                    <label class="form-label" for="ceo_title">{{ __('Job Title') }}</label>
                    <input id="ceo_title" name="ceo_title" class="form-input" value="{{ old('ceo_title', $settings['ceo_title'] ?? ($defaults['title'] ?? 'Chief Executive Officer')) }}">
                </div>
                <div>
                    <label class="form-label" for="ceo_company_label">{{ __('Company Label') }}</label>
                    <input id="ceo_company_label" name="ceo_company_label" class="form-input" value="{{ old('ceo_company_label', $settings['ceo_company_label'] ?? 'CBR Asset Finance') }}">
                </div>
                <div>
                    <label class="form-label" for="ceo_signature_text">{{ __('Signature Text') }}</label>
                    <input id="ceo_signature_text" name="ceo_signature_text" class="form-input" value="{{ old('ceo_signature_text', $settings['ceo_signature_text'] ?? '') }}">
                </div>
            </div>
            <div>
                <label class="form-label" for="ceo_quote">{{ __('CEO Quote') }}</label>
                <textarea id="ceo_quote" name="ceo_quote" rows="3" class="form-textarea">{{ old('ceo_quote', $settings['ceo_quote'] ?? ($defaults['quote'] ?? '')) }}</textarea>
            </div>
            <div>
                <label class="form-label" for="ceo_bio">{{ __('CEO Biography / Message') }}</label>
                <textarea id="ceo_bio" name="ceo_bio" rows="8" class="form-textarea">{{ old('ceo_bio', $settings['ceo_bio'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label" for="ceo_image">{{ __('CEO Photograph') }}</label>
                <input type="file" id="ceo_image" name="ceo_image" accept="image/jpeg,image/png,image/webp" class="form-input">
                @if (! empty($settings['ceo_image']))
                    <div class="mt-3 flex items-center gap-4">
                        <img src="{{ public_upload_url($settings['ceo_image']) }}" alt="" class="h-24 w-24 rounded-xl object-cover">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remove_ceo_image" value="1">
                            {{ __('Remove Image') }}
                        </label>
                    </div>
                @endif
                <p class="mt-1.5 text-xs text-slate-500">{{ __('JPG, PNG or WebP. Max 4MB.') }}</p>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
    </form>
@endsection
