@extends('admin.layouts.app')

@section('page_title', ($adminSiteName ?? '').' / '.__('Overview'))
@section('content')
    <x-admin.page-header :title="($adminSiteName ?? '').' / '.__('Overview')" />

    <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Published Articles', $stats['published_articles']],
            ['Draft Articles', $stats['draft_articles']],
            ['Team Members', $stats['team_members']],
            ['Active Testimonials', $stats['active_testimonials']],
            ['New Enquiries', $stats['new_enquiries']],
            ['Approved Enquiries', $stats['approved_enquiries']],
            ['Rejected Enquiries', $stats['rejected_enquiries']],
        ] as [$label, $value])
            <div class="admin-card">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold text-navy-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mb-8 flex flex-wrap gap-3">
        <a href="{{ admin_route('insights', 'create') }}" class="btn btn-primary">+ {{ __('New Blog Article') }}</a>
        <a href="{{ admin_route('team', 'create') }}" class="btn btn-outline">+ {{ __('Add Team Member') }}</a>
        <a href="{{ admin_route('testimonials', 'create') }}" class="btn btn-outline">+ {{ __('Add Testimonial') }}</a>
        <a href="{{ admin_route('about', 'edit') }}" class="btn btn-outline">{{ __('Manage CEO Profile') }}</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="admin-card">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-navy-900">{{ __('Recent Contact Enquiries') }}</h2>
                <a href="{{ admin_route('contacts', 'index') }}" class="text-sm font-semibold text-gold-600">{{ __('View all') }}</a>
            </div>
            @forelse ($recentContacts as $contact)
                <div class="flex items-start justify-between gap-3 border-t border-surface-200 py-3 first:border-0 first:pt-0">
                    <div>
                        <p class="font-semibold text-navy-900">{{ $contact->name }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $contact->subject ?: 'General enquiry' }} · {{ $contact->email }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $contact->created_at?->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize
                            {{ $contact->status->value === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($contact->status->value === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-sky-50 text-sky-700') }}">
                            {{ $contact->status->value }}
                        </span>
                        <a href="{{ admin_route('contacts', 'show', ['contact' => $contact]) }}" class="mt-2 block text-xs font-semibold text-gold-600">{{ __('View') }}</a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('No enquiries yet.') }}</p>
            @endforelse
        </div>

        <div class="admin-card">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-navy-900">{{ __('Recent Articles') }}</h2>
                <a href="{{ admin_route('insights', 'index') }}" class="text-sm font-semibold text-gold-600">{{ __('View all') }}</a>
            </div>
            @forelse ($recentArticles as $article)
                <div class="flex items-start justify-between gap-3 border-t border-surface-200 py-3 first:border-0 first:pt-0">
                    <div>
                        <p class="font-semibold text-navy-900">{{ $article->title }}</p>
                        <p class="mt-1 text-xs capitalize text-slate-500">{{ $article->status->value }} · {{ $article->published_at?->format('d M Y') ?: '—' }}</p>
                    </div>
                    <a href="{{ admin_route('insights', 'edit', ['insight' => $article]) }}" class="text-xs font-semibold text-gold-600">{{ __('Edit') }}</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('No articles yet.') }}</p>
            @endforelse
        </div>
    </div>
@endsection
