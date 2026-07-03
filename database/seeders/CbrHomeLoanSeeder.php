<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSiteContent;
use Illuminate\Database\Seeder;

class CbrHomeLoanSeeder extends Seeder
{
    use SeedsSiteContent;

    public function run(): void
    {
        $siteKey = 'cbr-home-loan';

        $this->seedServices($siteKey, [
            [
                'slug' => 'home-loans',
                'title' => 'Home Loans',
                'short_description' => 'Competitive home loan solutions for owner-occupiers across Australia.',
                'full_description' => 'We compare lenders and structure loans with the right features, rates, and repayment flexibility for your home purchase.',
                'icon' => 'home',
            ],
            [
                'slug' => 'investment-loans',
                'title' => 'Investment Loans',
                'short_description' => 'Tailored finance for residential investment properties.',
                'full_description' => 'Our brokers structure investment loans with appropriate LVR, interest-only options, and offset strategies aligned to your portfolio goals.',
                'icon' => 'building',
            ],
            [
                'slug' => 'refinancing',
                'title' => 'Refinancing',
                'short_description' => 'Review and refinance your existing loan to save money or access equity.',
                'full_description' => 'We negotiate better rates and loan structures to reduce repayments, consolidate debt, or unlock equity for your next move.',
                'icon' => 'refresh',
            ],
            [
                'slug' => 'loan-review',
                'title' => 'Loan Review',
                'short_description' => 'Independent assessment of your current loan against the market.',
                'full_description' => 'A complimentary loan health check to identify savings opportunities, feature gaps, and better-fit products from our lender panel.',
                'icon' => 'search',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'How much deposit do I need for a home loan?',
                'answer' => 'Deposit requirements vary by lender and loan type. Many first home buyers can start from 5–10% with LMI, subject to eligibility.',
            ],
            [
                'question' => 'Do you charge brokerage fees?',
                'answer' => 'In most cases our service is paid by the lender. We will always disclose any fees before proceeding.',
            ],
        ]);

        $this->seedTestimonials($siteKey, [
            [
                'name' => 'Emily Chen',
                'position' => 'First Home Buyer',
                'company' => null,
                'review' => 'CBR Home Loan made our first purchase straightforward. They explained every step clearly.',
                'rating' => 5,
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'loans@cbrhomeloan.com',
            'contact_phone' => '+61 2 6200 0002',
            'office_address' => 'Level 4, 12 Mort St, Canberra ACT 2600',
        ]);
    }
}
