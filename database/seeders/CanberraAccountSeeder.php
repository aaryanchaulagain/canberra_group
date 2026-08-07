<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSiteContent;
use Illuminate\Database\Seeder;

class CanberraAccountSeeder extends Seeder
{
    use SeedsSiteContent;

    public function run(): void
    {
        $siteKey = 'canberra-account';

        $this->seedServices($siteKey, [
            [
                'slug' => 'taxation-advisory-compliance',
                'title' => 'Taxation Advisory & Compliance',
                'short_description' => 'Strategic tax planning and accurate return preparation for individuals and businesses.',
                'full_description' => 'We deliver proactive tax planning, lodgement support, and year-round advice to minimise liability while maintaining full ATO compliance.',
                'icon' => 'document',
            ],
            [
                'slug' => 'self-managed-super-funds-smsf',
                'title' => 'Self-Managed Super Funds (SMSF)',
                'short_description' => 'Expert self-managed super fund setup, compliance, and administration.',
                'full_description' => 'Our SMSF specialists manage setup, annual compliance, audits coordination, and strategic contribution planning.',
                'icon' => 'shield',
            ],
            [
                'slug' => 'business-advisory-growth-strategy',
                'title' => 'Business Advisory & Growth Strategy',
                'short_description' => 'Practical advisory support to help your business grow with confidence.',
                'full_description' => 'From cash-flow planning to growth strategy, we help owners make clearer financial decisions.',
                'icon' => 'chart',
            ],
            [
                'slug' => 'accounting-financial-reporting',
                'title' => 'Accounting & Financial Reporting',
                'short_description' => 'Complete accounting solutions for growing Australian businesses.',
                'full_description' => 'From bookkeeping to management accounts, we keep your financial records accurate, timely, and decision-ready.',
                'icon' => 'calculator',
            ],
            [
                'slug' => 'business-structuring-asset-protection',
                'title' => 'Business Structuring & Asset Protection',
                'short_description' => 'Structure your affairs for efficiency, compliance and protection.',
                'full_description' => 'We advise on entity structures, ownership arrangements and asset-protection considerations.',
                'icon' => 'building',
            ],
            [
                'slug' => 'tax-planning-wealth-strategies',
                'title' => 'Tax Planning & Wealth Strategies',
                'short_description' => 'Forward-looking tax and wealth planning for individuals and families.',
                'full_description' => 'Stay compliant with confidence through expert regulatory guidance and long-term tax strategy.',
                'icon' => 'check',
            ],
        ]);

        $this->seedArticles($siteKey, [
            [
                'slug' => 'maximising-wealth-through-strategic-tax-planning',
                'title' => 'Maximising Wealth Through Strategic Tax Planning',
                'excerpt' => 'Effective tax planning is about more than simply meeting compliance obligations—it is about creating opportunities to grow, protect, and preserve your wealth.',
                'content' => '<p>Effective tax planning is about more than simply meeting compliance obligations—it is about creating opportunities to grow, protect, and preserve your wealth. With the right strategies in place, individuals and businesses can make informed decisions that support long-term financial success.</p>',
                'image' => 'storage/articles/BqMqdSG9O5MaZqHhP0GObWrpHAuXlYHi2dwoyhom.png',
                'category' => 'tax-insights',
                'published_at' => '2026-06-03',
                'meta_description' => 'Strategic tax planning insights from Canberra Accountants.',
            ],
            [
                'slug' => 'year-end-tax-planning-tips',
                'title' => 'Year-End Tax Planning Tips for Australian Businesses',
                'excerpt' => 'Essential strategies to optimise your tax position before 30 June.',
                'content' => '<p>Essential strategies to optimise your tax position before 30 June. Review deductions, super contributions, asset purchases, and profit position with your adviser before the financial year ends.</p>',
                'category' => 'tax-insights',
                'published_at' => '2026-06-01',
                'meta_description' => 'Year-end tax planning tips for Australian businesses.',
            ],
            [
                'slug' => 'end-of-financial-year-checklist',
                'title' => 'End of Financial Year Checklist for Small Business',
                'excerpt' => 'Key steps to prepare your business for EOFY with confidence.',
                'content' => '<p>Review outstanding invoices, reconcile accounts, and gather deduction documentation before lodging. Start early to avoid last-minute stress and maximise legitimate claims.</p><p>Work with your adviser to review profit position, super contributions, and asset purchases before 30 June.</p>',
                'meta_description' => 'EOFY checklist for Australian small businesses.',
            ],
            [
                'slug' => 'understanding-bas-deadlines',
                'title' => 'Understanding BAS Deadlines',
                'excerpt' => 'A practical guide to BAS reporting cycles and lodgement dates.',
                'content' => '<p>BAS deadlines depend on your reporting cycle — monthly, quarterly, or annually. Missing a deadline can result in penalties and cash flow surprises.</p><p>We help you stay on track with automated reminders and professional preparation.</p>',
                'meta_description' => 'Guide to BAS reporting deadlines in Australia.',
            ],
        ]);

        $this->seedTeamMembers($siteKey, [
            [
                'slug' => 'subash-basnet-mipa',
                'name' => 'Subash Basnet, MIPA',
                'position' => 'Director / Credit Advisor',
                'image' => 'storage/team/lknuYgarGJI1kKVtV3MYtuVdBab9Ze7xVaPIpTAm.png',
            ],
            [
                'slug' => 'arjun-prasain',
                'name' => 'Arjun Prasain',
                'position' => 'Director / Senior Tax Advisor',
                'image' => 'storage/team/4Mi4HjtV4xaLbeQX5QgdhMDMCQ2t4t7x53ZH85BA.png',
            ],
            [
                'slug' => 'james-mitchell',
                'name' => 'James Mitchell',
                'position' => 'Managing Director',
            ],
            [
                'slug' => 'sarah-chen',
                'name' => 'Sarah Chen',
                'position' => 'Senior Tax Advisor',
            ],
        ]);

        $this->seedCompanies($siteKey, [
            [
                'slug' => 'canberra-accountants-group',
                'name' => 'Canberra Accountants Group',
                'description' => 'The flagship accounting practice of our national group.',
                'content' => '<p>Canberra Accountants Group is the flagship accounting practice within our national group, delivering premium taxation, accounting, and advisory services across Australia.</p>',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'Do you work with small businesses?',
                'answer' => 'Yes. We support sole traders, partnerships, companies, and growing SMEs across Canberra and surrounding regions.',
            ],
            [
                'question' => 'Can you manage my bookkeeping remotely?',
                'answer' => 'Absolutely. We use secure cloud accounting platforms to deliver bookkeeping and reporting services remotely.',
            ],
        ]);

        $this->seedTestimonials($siteKey, [
            [
                'name' => 'James Porter',
                'position' => 'Director',
                'company' => 'Porter Plumbing',
                'review' => 'Canberra Account streamlined our BAS and payroll. Their team is responsive and thorough.',
                'rating' => 5,
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'subash@canberraaccounts.com.au',
            'contact_phone' => '+61 2 6100 0001',
            'office_address' => 'Level 2, 45 Canberra Ave, Canberra ACT 2600',
        ]);
    }
}
