@php
    $logo = asset('images/canberra-account/logo.png');
    $logoFallback = asset('images/canberra-account/logo.svg');
    $logoSrc = is_file(public_path('images/canberra-account/logo.png')) ? $logo : $logoFallback;
@endphp

<footer class="bg-navy-950 text-slate-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
            <div>
                <a href="{{ site_url('/') }}" class="inline-flex items-center gap-3 mb-4 group">
                    <img src="{{ $logoSrc }}" alt="" class="h-10 w-auto max-w-[8.5rem] object-contain shrink-0" width="112" height="36" loading="lazy">
                    <span class="font-serif text-xl text-white group-hover:text-gold-400 transition">Canberra Accountants</span>
                </a>
                <p class="text-sm leading-relaxed">Premium accounting, taxation and advisory services across Australia.</p>
                <p class="mt-4 text-xs text-slate-400">ABN: 76 676 815 080</p>
                <p class="text-xs text-slate-400">Tax Agent: 26258136</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Services</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ site_url('/services/taxation-advisory-compliance') }}" class="hover:text-gold-400 transition">Taxation Advisory &amp; Compliance</a></li>
                    <li><a href="{{ site_url('/services/self-managed-super-funds-smsf') }}" class="hover:text-gold-400 transition">Self-Managed Super Funds (SMSF)</a></li>
                    <li><a href="{{ site_url('/services/business-advisory-growth-strategy') }}" class="hover:text-gold-400 transition">Business Advisory &amp; Growth Advisory</a></li>
                    <li><a href="{{ site_url('/services/accounting-financial-reporting') }}" class="hover:text-gold-400 transition">Accounting &amp; Financial Reporting</a></li>
                    <li><a href="{{ site_url('/services/business-structuring-asset-protection') }}" class="hover:text-gold-400 transition">Business Structuring &amp; Asset Protection</a></li>
                    <li><a href="{{ site_url('/services/tax-planning-wealth-strategies') }}" class="hover:text-gold-400 transition">Tax Planning &amp; Wealth Strategies</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Company</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ site_url('/about') }}" class="hover:text-gold-400 transition">About Us</a></li>
                    <li><a href="{{ site_url('/team') }}" class="hover:text-gold-400 transition">Our Team</a></li>
                    <li><a href="{{ site_url('/insights') }}" class="hover:text-gold-400 transition">Insights</a></li>
                    <li><a href="{{ site_url('/contact') }}" class="hover:text-gold-400 transition">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Contact</h4>
                <p class="text-sm">
                    <a href="tel:0261906075" class="hover:text-gold-400">(02) 6190 6075</a>
                </p>
                <p class="text-sm mt-2">
                    <a href="mailto:info@canberraaccountants.com.au" class="hover:text-gold-400">info@canberraaccountants.com.au</a>
                </p>
                <p class="text-sm mt-4 text-slate-400">Service Areas: Canberra, Sydney, Hobart, Adelaide, Australia Wide</p>
            </div>
        </div>
        <div class="border-t border-navy-800 mt-12 pt-8 text-center">
            <p class="text-sm text-white">&copy; {{ date('Y') }} Canberra Accountants. All rights reserved.</p>
            <p class="mt-2 text-xs text-slate-400">
                Developed by <span class="text-white font-semibold tracking-wide">RAMROSOFT</span>
            </p>
            <p class="mt-2 text-xs text-slate-500">CRN: 577972</p>
        </div>
    </div>
</footer>
