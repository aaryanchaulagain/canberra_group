<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSiteContent;
use Illuminate\Database\Seeder;

class MainSiteSeeder extends Seeder
{
    use SeedsSiteContent;

    public function run(): void
    {
        $siteKey = 'main-site';

        $this->seedServices($siteKey, [
            [
                'slug' => 'financial-planning',
                'title' => 'Financial Planning',
                'short_description' => 'Comprehensive financial planning strategies tailored to your life goals and long-term wealth objectives.',
                'full_description' => 'Our financial planning service helps individuals and families build sustainable wealth through structured goal setting, cash flow management, investment alignment, and risk review.',
                'icon' => 'chart-line',
            ],
            [
                'slug' => 'wealth-management',
                'title' => 'Wealth Management',
                'short_description' => 'Professional portfolio oversight and wealth preservation for high-net-worth clients.',
                'full_description' => 'We provide disciplined wealth management covering asset allocation, portfolio monitoring, tax-aware investing, and ongoing performance reporting.',
                'icon' => 'briefcase',
            ],
            [
                'slug' => 'insurance-advisory',
                'title' => 'Insurance Advisory',
                'short_description' => 'Protect what matters most with tailored life, income, and asset protection solutions.',
                'full_description' => 'Our advisers assess your protection needs and recommend appropriate life, TPD, trauma, and income protection cover aligned with your financial plan.',
                'icon' => 'shield',
            ],
            [
                'slug' => 'corporate-finance',
                'title' => 'Corporate Finance',
                'short_description' => 'Strategic finance solutions for growing businesses and corporate groups.',
                'full_description' => 'We support businesses with capital structuring, acquisition finance, cash flow optimisation, and board-level financial advisory.',
                'icon' => 'building',
            ],
        ]);

        $this->seedPages($siteKey, [
            [
                'slug' => 'about',
                'title' => 'About Us',
                'meta_description' => 'Learn about Canberra Financial Group and our commitment to trusted financial services.',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'meta_description' => 'Privacy policy for Canberra Financial Group.',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'What services does Canberra Financial Group offer?',
                'answer' => 'We offer financial planning, wealth management, insurance advisory, and corporate finance services across our specialist brands.',
            ],
            [
                'question' => 'How do I contact the right specialist team?',
                'answer' => 'Visit our contact page or reach out to Canberra Accountants, CBR Home Loan, or CBR Asset Finance directly through their dedicated websites.',
            ],
        ]);

        $this->seedTestimonials($siteKey, [
            [
                'name' => 'Sarah Mitchell',
                'position' => 'Business Owner',
                'company' => 'Mitchell & Co.',
                'review' => 'Canberra Financial Group provided clear guidance that helped us structure our finances with confidence.',
                'rating' => 5,
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'info@canberragroup.com',
            'contact_phone' => '+61 2 6000 0000',
            'office_address' => 'Canberra ACT, Australia',
        ]);
    }
}
