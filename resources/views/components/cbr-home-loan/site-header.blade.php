@php
    $logo = asset('images/cbr-home-loan/logo.svg');
@endphp

<header class="hl-header sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18 py-3">
            <a href="{{ site_url('/') }}" class="flex items-center gap-3 shrink-0" aria-label="CBR Home Loan — Home">
                <img src="{{ $logo }}" alt="CBR Home Loan" class="h-10 w-auto" width="140" height="40">
                <span class="hidden sm:block font-serif text-lg font-semibold text-navy-900">CBR Home Loan</span>
            </a>

            <div class="hidden lg:flex items-center gap-6 xl:gap-8">
                <nav class="flex items-center gap-6 text-sm font-medium text-navy-800">
                    <a href="{{ site_url('/about') }}" class="hl-nav-link">About</a>
                    <div class="relative" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                        <button type="button" class="hl-nav-link flex items-center gap-1">
                            Loan Services
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="servicesOpen" x-transition @click.outside="servicesOpen = false" x-cloak class="absolute top-full left-0 z-50 w-72 bg-white shadow-xl rounded-xl border border-slate-100 py-2 mt-1">
                            <a href="{{ site_url('/services/first-home-buyer-loans') }}" class="hl-dropdown-link">First Home Buyer Loans</a>
                            <a href="{{ site_url('/services/refinancing') }}" class="hl-dropdown-link">Refinancing</a>
                            <a href="{{ site_url('/services/investment-property-loans') }}" class="hl-dropdown-link">Investment Property Loans</a>
                            <a href="{{ site_url('/services/construction-loans') }}" class="hl-dropdown-link">Construction Loans</a>
                            <a href="{{ site_url('/services/self-employed-home-loans') }}" class="hl-dropdown-link">Self-Employed Home Loans</a>
                            <a href="{{ site_url('/services/low-deposit-home-loans') }}" class="hl-dropdown-link">Low Deposit Home Loans</a>
                            <a href="{{ site_url('/services/debt-consolidation') }}" class="hl-dropdown-link">Debt Consolidation</a>
                            <a href="{{ site_url('/services') }}" class="hl-dropdown-link hl-dropdown-link--accent border-t mt-1">View All Services</a>
                        </div>
                    </div>
                    <div class="relative" @mouseenter="calcOpen = true" @mouseleave="calcOpen = false">
                        <button type="button" class="hl-nav-link flex items-center gap-1">
                            Calculators
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="calcOpen" x-transition @click.outside="calcOpen = false" x-cloak class="absolute top-full left-0 z-50 w-64 bg-white shadow-xl rounded-xl border border-slate-100 py-2 mt-1">
                            <a href="{{ site_url('/calculators/borrowing-power') }}" class="hl-dropdown-link">Borrowing Power</a>
                            <a href="{{ site_url('/calculators/loan-repayment') }}" class="hl-dropdown-link">Loan Repayment</a>
                            <a href="{{ site_url('/calculators/refinance-savings') }}" class="hl-dropdown-link">Refinance Savings</a>
                            <a href="{{ site_url('/calculators') }}" class="hl-dropdown-link hl-dropdown-link--accent border-t mt-1">All Calculators</a>
                        </div>
                    </div>
                    <a href="{{ site_url('/blogs') }}" class="hl-nav-link">Blogs</a>
                    <a href="{{ site_url('/faqs') }}" class="hl-nav-link">FAQs</a>
                    <a href="{{ site_url('main-site') }}" class="hl-nav-link text-gold-600 font-semibold">Back to Group</a>
                </nav>
                <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary">Apply Now</a>
            </div>

            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-navy-900" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden border-t bg-white px-4 py-4 space-y-2">
        <a href="{{ site_url('/about') }}" class="block py-2">About</a>
        <a href="{{ site_url('/services') }}" class="block py-2">Loan Services</a>
        <a href="{{ site_url('/calculators') }}" class="block py-2">Calculators</a>
        <a href="{{ site_url('/blogs') }}" class="block py-2">Blogs</a>
        <a href="{{ site_url('/faqs') }}" class="block py-2">FAQs</a>
        <a href="{{ site_url('main-site') }}" class="block py-2 text-gold-600 font-medium">Back to Group</a>
        <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary block text-center mt-3">Apply Now</a>
    </div>
</header>
