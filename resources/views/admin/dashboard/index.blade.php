@extends('admin.layouts.app')

@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <section>
            <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Site & Content</h2>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Sites', 'value' => $stats['sites'], 'color' => 'text-gold-600'],
                    ['label' => 'Services', 'value' => $stats['services'], 'color' => 'text-navy-900'],
                    ['label' => 'Insights', 'value' => $stats['articles'], 'color' => 'text-navy-900'],
                    ['label' => 'Contacts', 'value' => $stats['contacts'], 'color' => 'text-navy-900'],
                ] as $card)
                    <div class="admin-card">
                        <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-3xl font-semibold {{ $card['color'] }}">{{ number_format($card['value']) }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section>
            <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Leads</h2>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="admin-card">
                    <p class="text-sm text-slate-500">Leads</p>
                    <p class="mt-2 text-3xl font-semibold text-navy-900">{{ number_format($stats['leads']) }}</p>
                </div>
            </div>
        </section>

        <section>
            <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Recent Enquiries</h2>
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="admin-card">
                    <h3 class="mb-4 text-lg font-semibold">{{ __('Recent Contacts') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Site') }}</th><th>{{ __('Status') }}</th></tr></thead>
                            <tbody class="divide-y divide-surface-200">
                                @forelse ($recentContacts as $contact)
                                    <tr>
                                        <td><a href="{{ admin_route('contacts', 'show', ['contact' => $contact], app(\App\Support\AdminSiteRegistry::class)->slugFromSiteKey($contact->site_key)) }}" class="link-gold">{{ $contact->name }}</a></td>
                                        <td>{{ $contact->site_key }}</td>
                                        <td><span class="admin-badge bg-surface-100">{{ $contact->status->value }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-slate-500">{{ __('No contacts yet.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="admin-card">
                    <h3 class="mb-4 text-lg font-semibold">{{ __('Recent Leads') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Site') }}</th><th>{{ __('Status') }}</th></tr></thead>
                            <tbody class="divide-y divide-surface-200">
                                @forelse ($recentLeads as $lead)
                                    <tr>
                                        <td><a href="{{ route('admin.leads.show', $lead) }}" class="link-gold">{{ $lead->name }}</a></td>
                                        <td>{{ $lead->site_key }}</td>
                                        <td><span class="admin-badge bg-surface-100">{{ $lead->status->value }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-slate-500">{{ __('No leads yet.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
