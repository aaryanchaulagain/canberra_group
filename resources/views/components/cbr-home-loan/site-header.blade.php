@php
    $logo = asset('images/cbr-home-loan/logo.svg');
    $loanServices = [
        ['href' => '/services/first-home-buyer-loans', 'label' => 'First Home Buyer Loans'],
        ['href' => '/services/refinancing', 'label' => 'Refinancing'],
        ['href' => '/services/investment-property-loans', 'label' => 'Investment Property Loans'],
        ['href' => '/services/construction-loans', 'label' => 'Construction Loans'],
        ['href' => '/services/self-employed-home-loans', 'label' => 'Self-Employed Home Loans'],
        ['href' => '/services/low-deposit-home-loans', 'label' => 'Low Deposit Home Loans'],
        ['href' => '/services/debt-consolidation', 'label' => 'Debt Consolidation'],
    ];
    $calculators = [
        ['href' => '/calculators/borrowing-power', 'label' => 'Borrowing Power'],
        ['href' => '/calculators/loan-repayment', 'label' => 'Loan Repayment'],
        ['href' => '/calculators/refinance-savings', 'label' => 'Refinance Savings'],
    ];
@endphp

<header class="hl-header sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18 py-3">
            <a href="{{ site_url('/') }}" class="flex items-center gap-3 shrink-0" aria-label="CBR Home Loan — Home">
                <img src="{{ $logo }}" alt="CBR Home Loan" class="h-10 w-auto" width="140" height="40" decoding="async">
                <span class="hidden sm:block font-serif text-lg font-semibold text-navy-900">CBR Home Loan</span>
            </a>

            <div class="hidden lg:flex items-center gap-6 xl:gap-8">
                <nav class="flex items-center gap-6 text-sm font-medium text-navy-800">
                    <a href="{{ site_url('/about') }}" class="hl-nav-link">About</a>
                    <div class="relative" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                        <button type="button" class="hl-nav-link flex items-center gap-1" :aria-expanded="servicesOpen.toString()">
                            Loan Services
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="servicesOpen" x-transition @click.outside="servicesOpen = false" x-cloak class="absolute top-full left-0 z-50 w-72 bg-white shadow-xl rounded-xl border border-slate-100 py-2 mt-1">
                            @foreach ($loanServices as $item)
                                <a href="{{ site_url($item['href']) }}" class="hl-dropdown-link">{{ $item['label'] }}</a>
                            @endforeach
                            <a href="{{ site_url('/services') }}" class="hl-dropdown-link hl-dropdown-link--accent border-t mt-1">View All Services</a>
                        </div>
                    </div>
                    <div class="relative" @mouseenter="calcOpen = true" @mouseleave="calcOpen = false">
                        <button type="button" class="hl-nav-link flex items-center gap-1" :aria-expanded="calcOpen.toString()">
                            Calculators
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="calcOpen" x-transition @click.outside="calcOpen = false" x-cloak class="absolute top-full left-0 z-50 w-64 bg-white shadow-xl rounded-xl border border-slate-100 py-2 mt-1">
                            @foreach ($calculators as $item)
                                <a href="{{ site_url($item['href']) }}" class="hl-dropdown-link">{{ $item['label'] }}</a>
                            @endforeach
                            <a href="{{ site_url('/calculators') }}" class="hl-dropdown-link hl-dropdown-link--accent border-t mt-1">All Calculators</a>
                        </div>
                    </div>
                    <a href="{{ site_url('/blogs') }}" class="hl-nav-link">Blogs</a>
                    <a href="{{ site_url('/faqs') }}" class="hl-nav-link">FAQs</a>
                    <a href="{{ site_url('main-site') }}" class="hl-nav-link text-gold-600 font-semibold">Back to Group</a>
                </nav>
                <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary">Apply Now</a>
            </div>

            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-navy-900" aria-label="Menu" :aria-expanded="mobileOpen.toString()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden border-t bg-white px-4 py-4 space-y-1">
        <a href="{{ site_url('/about') }}" class="block py-2.5" @click="mobileOpen = false">About</a>

        <button type="button" class="flex w-full items-center justify-between py-2.5 text-left font-medium" @click="mobileServicesOpen = !mobileServicesOpen" :aria-expanded="mobileServicesOpen.toString()">
            <span>Loan Services</span>
            <svg class="h-4 w-4 transition" :class="{ 'rotate-180': mobileServicesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="mobileServicesOpen" x-cloak class="space-y-1 border-l border-slate-200 pl-3">
            @foreach ($loanServices as $item)
                <a href="{{ site_url($item['href']) }}" class="block py-2 text-sm" @click="mobileOpen = false">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ site_url('/services') }}" class="block py-2 text-sm font-semibold text-gold-600" @click="mobileOpen = false">View All Services</a>
        </div>

        <button type="button" class="flex w-full items-center justify-between py-2.5 text-left font-medium" @click="mobileCalcOpen = !mobileCalcOpen" :aria-expanded="mobileCalcOpen.toString()">
            <span>Calculators</span>
            <svg class="h-4 w-4 transition" :class="{ 'rotate-180': mobileCalcOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="mobileCalcOpen" x-cloak class="space-y-1 border-l border-slate-200 pl-3">
            @foreach ($calculators as $item)
                <a href="{{ site_url($item['href']) }}" class="block py-2 text-sm" @click="mobileOpen = false">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ site_url('/calculators') }}" class="block py-2 text-sm font-semibold text-gold-600" @click="mobileOpen = false">All Calculators</a>
        </div>

        <a href="{{ site_url('/blogs') }}" class="block py-2.5" @click="mobileOpen = false">Blogs</a>
        <a href="{{ site_url('/faqs') }}" class="block py-2.5" @click="mobileOpen = false">FAQs</a>
        <a href="{{ site_url('main-site') }}" class="block py-2.5 text-gold-600 font-medium" @click="mobileOpen = false">Back to Group</a>
        <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary block text-center mt-3" @click="mobileOpen = false">Apply Now</a>
    </div>
</header>
