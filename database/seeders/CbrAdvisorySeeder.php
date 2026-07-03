<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSiteContent;
use Illuminate\Database\Seeder;

class CbrAdvisorySeeder extends Seeder
{
    use SeedsSiteContent;

    public function run(): void
    {
        $siteKey = 'cbr-advisory';

        $this->seedServices($siteKey, [
            [
                'slug' => 'business-advisory',
                'title' => 'Business Advisory',
                'short_description' => 'Strategic guidance to strengthen business performance and growth.',
                'full_description' => 'We partner with business owners on strategy, cash flow, succession, and capital decisions with clear, actionable advice.',
                'icon' => 'briefcase',
            ],
            [
                'slug' => 'financial-planning',
                'title' => 'Financial Planning',
                'short_description' => 'Personalised financial plans aligned to your life goals.',
                'full_description' => 'Comprehensive planning covering cash flow, investments, superannuation, and retirement with ongoing review and adjustment.',
                'icon' => 'chart',
            ],
            [
                'slug' => 'risk-insurance',
                'title' => 'Risk & Insurance',
                'short_description' => 'Protect your family and assets with tailored risk solutions.',
                'full_description' => 'We assess life, TPD, trauma, and income protection needs to ensure your financial plan is properly protected.',
                'icon' => 'shield',
            ],
            [
                'slug' => 'wealth-creation',
                'title' => 'Wealth Creation',
                'short_description' => 'Disciplined strategies to build and preserve long-term wealth.',
                'full_description' => 'Evidence-based investment approaches with portfolio construction, diversification, and regular performance monitoring.',
                'icon' => 'trending',
            ],
        ]);

        $this->seedArticles($siteKey, [
            [
                'slug' => 'retirement-income-basics',
                'title' => 'Retirement Income Basics',
                'excerpt' => 'Understanding how to structure income in retirement.',
                'content' => '<p>A mix of super pensions, investments, and Centrelink considerations forms a robust retirement income plan.</p><p>Start planning early to maximise compounding and reduce uncertainty in your transition to retirement.</p>',
                'meta_description' => 'Introduction to retirement income planning in Australia.',
            ],
            [
                'slug' => 'building-investment-discipline',
                'title' => 'Building Investment Discipline',
                'excerpt' => 'Why consistency matters more than timing the market.',
                'content' => '<p>Long-term wealth is built through disciplined contributions, diversification, and staying invested through market cycles.</p><p>We help clients define a strategy they can stick with through changing conditions.</p>',
                'meta_description' => 'Investment discipline for long-term wealth creation.',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'Are you a licensed financial adviser?',
                'answer' => 'CBR Advisory operates under appropriate Australian financial services licensing and compliance frameworks.',
            ],
            [
                'question' => 'What should I bring to an initial consultation?',
                'answer' => 'Bring recent super statements, investment summaries, insurance policies, and a summary of your financial goals.',
            ],
        ]);

        $this->seedTestimonials($siteKey, [
            [
                'name' => 'David Nguyen',
                'position' => 'Executive',
                'company' => 'Nguyen Consulting',
                'review' => 'CBR Advisory gave us a clear retirement roadmap. Professional, transparent, and thorough.',
                'rating' => 5,
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'advice@cbradvisory.com',
            'contact_phone' => '+61 2 6300 0003',
            'office_address' => 'Suite 8, 100 Northbourne Ave, Canberra ACT 2600',
        ]);
    }
}
