<footer class="hl-footer bg-navy-950 text-slate-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <p class="font-serif text-xl text-white mb-3">CBR Home Loan</p>
                <p class="text-sm leading-relaxed">Expert mortgage broking for home buyers, investors and refinancers across Australia.</p>
                <p class="mt-4 text-xs text-slate-500">Australian Credit Licence information available on request. We act as your broker, not the lender.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-sm">Loan Services</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ site_url('/services/first-home-buyer-loans') }}" class="hl-footer-link">First Home Buyer Loans</a></li>
                    <li><a href="{{ site_url('/services/refinancing') }}" class="hl-footer-link">Refinancing</a></li>
                    <li><a href="{{ site_url('/services/investment-property-loans') }}" class="hl-footer-link">Investment Property Loans</a></li>
                    <li><a href="{{ site_url('/services/construction-loans') }}" class="hl-footer-link">Construction Loans</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-sm">Resources</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ site_url('/calculators') }}" class="hl-footer-link">Calculators</a></li>
                    <li><a href="{{ site_url('/blogs') }}" class="hl-footer-link">Blogs</a></li>
                    <li><a href="{{ site_url('/faqs') }}" class="hl-footer-link">FAQs</a></li>
                    <li><a href="{{ site_url('/about') }}" class="hl-footer-link">About Us</a></li>
                    <li><a href="{{ site_url('/contact') }}" class="hl-footer-link">Apply Now</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-sm">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ site_url('/privacy-policy') }}" class="hl-footer-link">Privacy Policy</a></li>
                    <li><a href="{{ site_url('/terms') }}" class="hl-footer-link">Terms of Use</a></li>
                    <li><a href="{{ site_url('/credit-guide') }}" class="hl-footer-link">Credit Guide</a></li>
                    <li><a href="{{ site_url('/complaints') }}" class="hl-footer-link">Complaints</a></li>
                </ul>
            </div>
        </div>

        <x-cbr-home-loan.disclaimer class="mt-10" />

        <div class="border-t border-navy-800 mt-8 pt-6 text-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} CBR Home Loan — Canberra Financial Group. All rights reserved.</p>
            <p class="mt-2">General information only. This website does not constitute financial advice. Lending is subject to lender criteria and assessment.</p>
        </div>
    </div>
</footer>
