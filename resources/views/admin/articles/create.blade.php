@extends('admin.layouts.app')

@php
    $isEdit = isset($article->id);
    $pageLabel = $isEdit ? 'Edit article' : 'Add new article';
@endphp

@section('page_title', ($adminSiteName ?? '').' / '.$pageLabel)
@section('content')
    <x-admin.page-header :title="($adminSiteName ?? '').' / '.$pageLabel" />

    <div class="admin-card max-w-4xl">
        <p class="mb-6 text-sm text-slate-600 leading-relaxed">
            Write your article below. The page link is created automatically from the title. SEO fields are optional — leave them blank to use the title and short summary.
        </p>

        <form
            method="POST"
            action="{{ $isEdit ? admin_route('insights', 'update', ['insight' => $article]) : admin_route('insights', 'store') }}"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <input type="hidden" name="site_key" value="{{ $adminSiteKey }}">

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select" required>
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $article->status?->value) === $status->value)>{{ ucfirst($status->value) }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-slate-500">Choose <strong>Published</strong> to show this on the website.</p>
                </div>

                <div>
                    <label for="published_at" class="form-label">Publish date</label>
                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}"
                        class="form-input"
                    >
                    <p class="mt-1.5 text-xs text-slate-500">Optional. Used for sorting and display on the article page.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="title" class="form-label">Article title</label>
                    <input id="title" name="title" value="{{ old('title', $article->title) }}" class="form-input" required placeholder="e.g. Year-end tax tips for small business">
                    <p class="mt-1.5 text-xs text-slate-500">The main heading visitors see on the article page.</p>
                </div>

                <div>
                    <label for="category" class="form-label">Topic</label>
                    <input
                        id="category"
                        name="category"
                        value="{{ old('category', $article->category) }}"
                        class="form-input"
                        placeholder="e.g. tax-tips"
                    >
                    <p class="mt-1.5 text-xs text-slate-500">Helps group articles. Use a simple label like <code class="text-xs">tax-tips</code> or <code class="text-xs">home-loans</code>.</p>
                </div>

                <div>
                    <label for="image" class="form-label">Cover image</label>
                    <input type="file" id="image" name="image" accept="image/*" class="form-input">
                    @if ($article->image)
                        <p class="mt-1.5 text-xs text-slate-500">Current: {{ $article->image }}</p>
                    @else
                        <p class="mt-1.5 text-xs text-slate-500">Optional. Shown on the article card and page.</p>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="excerpt" class="form-label">Short summary</label>
                    <textarea id="excerpt" name="excerpt" class="form-textarea" rows="3" placeholder="A brief intro shown on the listing page...">{{ old('excerpt', $article->excerpt) }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-500">1–2 sentences. Also used for search engines if SEO description is blank.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="content" class="form-label">Article content</label>
                    <textarea id="content" name="content" class="form-textarea" rows="10" placeholder="Write the full article here...">{{ old('content', $article->content) }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-500">You can use basic HTML such as &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt; and &lt;strong&gt;. Scripts are stripped on save.</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))>
                        Featured article (show in Resources featured section)
                    </label>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 space-y-5">
                <div>
                    <h3 class="text-sm font-semibold text-navy-900">SEO settings (optional)</h3>
                    <p class="mt-1 text-xs text-slate-500">Only fill these in if you want a custom Google search result. Otherwise the title and short summary are used.</p>
                </div>

                <div>
                    <label for="meta_title" class="form-label">Search result title</label>
                    <input id="meta_title" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}" class="form-input" placeholder="Leave blank to use article title">
                </div>

                <div>
                    <label for="meta_description" class="form-label">Search result description</label>
                    <textarea id="meta_description" name="meta_description" class="form-textarea" rows="2" placeholder="Leave blank to use short summary">{{ old('meta_description', $article->meta_description) }}</textarea>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Save article</button>
                <a href="{{ admin_route('insights', 'index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
