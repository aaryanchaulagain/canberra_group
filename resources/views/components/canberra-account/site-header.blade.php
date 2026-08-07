@php
    $logoUrl = is_file(public_path('images/canberra-account/logo.png'))
        ? asset('images/canberra-account/logo.png')
        : asset('images/canberra-account/logo.svg');
@endphp

<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between min-h-[4.5rem] sm:min-h-20 py-2">
            <x-canberra-account.site-logo variant="header" :link="true" />
            <div class="hidden lg:flex items-center flex-1 justify-end gap-6 xl:gap-8 min-w-0 ml-4">
                <nav class="flex items-center gap-6 xl:gap-8 text-sm font-medium text-navy-800">
                    <a href="{{ site_url('/about') }}" class="hover:text-gold-600 transition whitespace-nowrap">About Us</a>
                    <div class="relative" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                        <button type="button" class="flex items-center gap-1 hover:text-gold-600 transition whitespace-nowrap">
                            Our Services
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="servicesOpen" x-transition @click.outside="servicesOpen = false" x-cloak class="absolute top-full left-0 z-50 w-80 bg-white shadow-xl rounded-lg border border-slate-100 py-2 mt-1">
                            <a href="{{ site_url('/services/taxation-advisory-compliance') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Taxation Advisory &amp; Compliance</a>
                            <a href="{{ site_url('/services/self-managed-super-funds-smsf') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Self-Managed Super Funds (SMSF)</a>
                            <a href="{{ site_url('/services/business-advisory-growth-strategy') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Business Advisory &amp; Growth Advisory</a>
                            <a href="{{ site_url('/services/accounting-financial-reporting') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Accounting &amp; Financial Reporting</a>
                            <a href="{{ site_url('/services/business-structuring-asset-protection') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Business Structuring &amp; Asset Protection</a>
                            <a href="{{ site_url('/services/tax-planning-wealth-strategies') }}" class="block px-4 py-2.5 hover:bg-slate-50 text-navy-800">Tax Planning &amp; Wealth Strategies</a>
                            <a href="{{ site_url('/services') }}" class="block px-4 py-2.5 text-gold-600 font-semibold border-t mt-1">View All Services</a>
                        </div>
                    </div>
                    <a href="{{ site_url('/team') }}" class="hover:text-gold-600 transition whitespace-nowrap">Team</a>
                    <a href="{{ site_url('/insights') }}" class="hover:text-gold-600 transition whitespace-nowrap">Insights</a>
                    <a href="{{ site_url('/companies') }}" class="hover:text-gold-600 transition whitespace-nowrap">Our Companies</a>
                    <a href="{{ site_url('/tax-return-form') }}" class="hover:text-gold-600 transition whitespace-nowrap">Tax Return Form</a>
                    <a href="{{ site_url('/business-form') }}" class="hover:text-gold-600 transition whitespace-nowrap">Business Form</a>
                    <a href="{{ site_url('main-site') }}" class="hover:text-gold-600 transition whitespace-nowrap text-gold-600 font-medium">Back to Group</a>
                </nav>
                <a href="{{ site_url('/contact') }}" class="relative z-10 inline-flex items-center shrink-0 px-5 py-2.5 bg-navy-900 text-white text-sm font-semibold rounded-lg hover:bg-navy-800 transition cursor-pointer whitespace-nowrap">Contact</a>
            </div>
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-navy-900" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
    <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden border-t bg-white px-4 py-4 space-y-3">
        <div class="pb-3 border-b border-slate-100">
            <x-canberra-account.site-logo variant="compact" :link="true" />
        </div>
        <a href="{{ site_url('/about') }}" class="block py-2" @click="mobileOpen = false">About Us</a>

        <button type="button" class="flex w-full items-center justify-between py-2 text-left font-medium" @click="mobileServicesOpen = ! mobileServicesOpen" :aria-expanded="(mobileServicesOpen ?? false).toString()">
            <span>Our Services</span>
            <svg class="h-4 w-4 transition" :class="{ 'rotate-180': mobileServicesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="mobileServicesOpen" x-cloak class="space-y-1 border-l border-slate-200 pl-3">
            <a href="{{ site_url('/services/taxation-advisory-compliance') }}" class="block py-2 text-sm" @click="mobileOpen = false">Taxation Advisory &amp; Compliance</a>
            <a href="{{ site_url('/services/self-managed-super-funds-smsf') }}" class="block py-2 text-sm" @click="mobileOpen = false">Self-Managed Super Funds (SMSF)</a>
            <a href="{{ site_url('/services/business-advisory-growth-strategy') }}" class="block py-2 text-sm" @click="mobileOpen = false">Business Advisory &amp; Growth Advisory</a>
            <a href="{{ site_url('/services/accounting-financial-reporting') }}" class="block py-2 text-sm" @click="mobileOpen = false">Accounting &amp; Financial Reporting</a>
            <a href="{{ site_url('/services/business-structuring-asset-protection') }}" class="block py-2 text-sm" @click="mobileOpen = false">Business Structuring &amp; Asset Protection</a>
            <a href="{{ site_url('/services/tax-planning-wealth-strategies') }}" class="block py-2 text-sm" @click="mobileOpen = false">Tax Planning &amp; Wealth Strategies</a>
            <a href="{{ site_url('/services') }}" class="block py-2 text-sm font-semibold text-gold-600" @click="mobileOpen = false">View All Services</a>
        </div>

        <a href="{{ site_url('/team') }}" class="block py-2" @click="mobileOpen = false">Team</a>
        <a href="{{ site_url('/insights') }}" class="block py-2" @click="mobileOpen = false">Insights</a>
        <a href="{{ site_url('/companies') }}" class="block py-2" @click="mobileOpen = false">Our Companies</a>
        <a href="{{ site_url('/tax-return-form') }}" class="block py-2" @click="mobileOpen = false">Tax Return Form</a>
        <a href="{{ site_url('/business-form') }}" class="block py-2" @click="mobileOpen = false">Business Form</a>
        <a href="{{ site_url('main-site') }}" class="block py-2 text-gold-600 font-medium border-t border-slate-200 pt-3 mt-1" @click="mobileOpen = false">Back to Group</a>
        <a href="{{ site_url('/contact') }}" class="block w-full text-center py-3 mt-2 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800" @click="mobileOpen = false">Contact</a>
    </div>
</header>
