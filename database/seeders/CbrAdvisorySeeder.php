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

        \App\Models\Service::query()
            ->where('site_key', $siteKey)
            ->whereIn('slug', ['financial-planning', 'risk-insurance', 'wealth-creation'])
            ->delete();

        \App\Models\Article::query()
            ->where('site_key', $siteKey)
            ->whereIn('slug', ['retirement-income-basics', 'building-investment-discipline'])
            ->delete();

        $this->seedServices($siteKey, [
            [
                'slug' => 'business-advisory',
                'title' => 'Business Advisory',
                'short_description' => 'Practical advice to help you understand your numbers, improve operations and make better business decisions.',
                'full_description' => 'We help business owners review performance, understand key numbers and plan practical next steps for stronger day-to-day decisions.',
                'icon' => 'briefcase',
            ],
            [
                'slug' => 'tax-advisory',
                'title' => 'Tax Advisory',
                'short_description' => 'Tax-aware planning and guidance to help your business stay compliant and make informed decisions.',
                'full_description' => 'We support business owners with tax planning conversations, timing considerations and coordination around key tax obligations.',
                'icon' => 'percent',
            ],
            [
                'slug' => 'virtual-cfo-services',
                'title' => 'Virtual CFO Services',
                'short_description' => 'Ongoing financial insight, reporting and strategic support without hiring a full-time CFO.',
                'full_description' => 'We provide reporting, forecasting, budget support and finance meeting preparation to help owners make informed decisions.',
                'icon' => 'chart',
            ],
            [
                'slug' => 'cash-flow-planning',
                'title' => 'Cash Flow Planning',
                'short_description' => 'Understand money coming in and going out, identify pressure points and plan ahead with confidence.',
                'full_description' => 'We build practical cash flow forecasts and help identify pressure points before they affect operations.',
                'icon' => 'trending',
            ],
            [
                'slug' => 'business-structuring',
                'title' => 'Business Structuring',
                'short_description' => 'Guidance on choosing and reviewing business structures based on growth, risk and tax considerations.',
                'full_description' => 'We help owners understand structure options and coordinate with tax and legal advisers where specialist input is required.',
                'icon' => 'building',
            ],
            [
                'slug' => 'startup-advisory',
                'title' => 'Startup Advisory',
                'short_description' => 'Support for new business owners with setup, planning, budgeting and compliance direction.',
                'full_description' => 'We guide founders through structure, registrations, early budgets, pricing and simple reporting routines.',
                'icon' => 'default',
            ],
            [
                'slug' => 'growth-strategy',
                'title' => 'Growth Strategy',
                'short_description' => 'Helping growing businesses review performance, set goals and build practical action plans.',
                'full_description' => 'We help owners review capacity, pricing, systems, funding needs and targets before making growth decisions.',
                'icon' => 'chart-line',
            ],
            [
                'slug' => 'management-reporting',
                'title' => 'Management Reporting',
                'short_description' => 'Clear monthly or quarterly reports that turn business numbers into useful insights.',
                'full_description' => 'We prepare management reports and dashboards that help owners track performance, margins, cash flow and KPIs.',
                'icon' => 'document',
            ],
            [
                'slug' => 'ato-compliance-support',
                'title' => 'ATO & Compliance Support',
                'short_description' => 'Support with tax obligations, reporting requirements and communication with regulatory bodies.',
                'full_description' => 'We help businesses plan compliance dates, prepare records and coordinate practical responses to ATO obligations.',
                'icon' => 'check',
            ],
            [
                'slug' => 'business-purchase-sale-advisory',
                'title' => 'Business Purchase and Sale Advisory',
                'short_description' => 'Guidance when buying, selling or reviewing a business opportunity.',
                'full_description' => 'We help owners and buyers review financial information, prepare for due diligence and understand business performance.',
                'icon' => 'search',
            ],
        ]);

        $this->seedArticles($siteKey, [
            [
                'slug' => 'how-to-improve-business-cash-flow',
                'title' => 'How to Improve Business Cash Flow',
                'excerpt' => 'Simple steps business owners can take to understand and plan cash flow.',
                'content' => '<p>Improving cash flow starts with visibility. Review when money comes in, when it goes out and which costs change as sales grow.</p><p>A rolling forecast, clear payment terms and regular review of debtors can help owners plan ahead with more confidence.</p>',
                'category' => 'cash-flow',
                'meta_description' => 'Practical cash flow improvement tips for Australian business owners.',
            ],
            [
                'slug' => 'why-management-reports-matter',
                'title' => 'Why Management Reports Matter',
                'excerpt' => 'Good management reports help owners understand performance before decisions are made.',
                'content' => '<p>Management reports turn accounting data into useful business information. They can show margins, trends, cash flow and performance against budget.</p><p>When reports are simple and consistent, business owners can make decisions earlier and with better context.</p>',
                'category' => 'reporting',
                'meta_description' => 'Why management reports are important for business owners.',
            ],
            [
                'slug' => 'business-structure-basics',
                'title' => 'Business Structure Basics',
                'excerpt' => 'A simple overview of why business structure matters as your business changes.',
                'content' => '<p>Your business structure can affect administration, tax, risk, ownership and future planning. The right structure depends on your goals and circumstances.</p><p>Business owners should review structure when starting, growing, adding partners, buying assets or preparing for sale.</p>',
                'category' => 'structure',
                'meta_description' => 'Business structure basics for Australian business owners.',
            ],
            [
                'slug' => 'tax-planning-for-growing-businesses',
                'title' => 'Tax Planning for Growing Businesses',
                'excerpt' => 'Why growing businesses should think about tax planning before year end.',
                'content' => '<p>Tax planning is most useful when it happens before key deadlines. Growth can change cash flow, profit, wages, GST and PAYG obligations.</p><p>Regular planning helps owners understand what may be due and how business decisions may affect future tax obligations.</p>',
                'category' => 'tax-planning',
                'meta_description' => 'Tax planning considerations for growing Australian businesses.',
            ],
            [
                'slug' => 'signs-your-business-needs-advisory-support',
                'title' => 'Signs Your Business Needs Advisory Support',
                'excerpt' => 'Common signs that business owners may benefit from more structured advisory support.',
                'content' => '<p>If you are unsure about cash flow, margins, pricing, staffing decisions or growth timing, advisory support may help bring structure to the decision-making process.</p><p>Advisory support can also help when reports are hard to interpret or when the business is changing quickly.</p>',
                'category' => 'business-advisory',
                'meta_description' => 'Signs your business may need advisory support.',
            ],
            [
                'slug' => 'accountant-vs-business-advisor',
                'title' => 'Difference Between an Accountant and Business Advisor',
                'excerpt' => 'Accountants and business advisors often work together, but their focus can be different.',
                'content' => '<p>An accountant often focuses on compliance, accounts and tax reporting. A business advisor usually focuses on forward-looking decisions, planning and performance improvement.</p><p>Many business owners benefit from both: accurate compliance work and practical advice about what the numbers mean.</p>',
                'category' => 'business-advisory',
                'meta_description' => 'Understand the difference between an accountant and a business advisor.',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'What does a business advisor do?',
                'answer' => 'A business advisor helps owners understand performance, plan cash flow, review structure, set priorities and make clearer business decisions.',
            ],
            [
                'question' => 'Do you only work with established businesses?',
                'answer' => 'No. We support startups, growing businesses and established businesses that need practical financial and operational guidance.',
            ],
            [
                'question' => 'Can you help with tax planning?',
                'answer' => 'Yes. We can help with proactive tax planning discussions and coordination around business tax obligations. Advice depends on your circumstances.',
            ],
            [
                'question' => 'Do you provide investment advice?',
                'answer' => 'This website is focused on business advisory and tax advisory support. We do not provide financial product advice through this website.',
            ],
        ]);

        $this->seedTestimonials($siteKey, [
            [
                'name' => 'David Nguyen',
                'position' => 'Managing Director',
                'company' => 'Nguyen Consulting',
                'review' => 'CBR Advisory helped us understand our cash flow and management reports in a way that made decisions much easier.',
                'rating' => 5,
            ],
            [
                'name' => 'Sarah Mitchell',
                'position' => 'Founder',
                'company' => 'Mitchell Studio',
                'review' => 'The advice was practical, clear and focused on what we could actually implement in the business.',
                'rating' => 5,
            ],
        ]);

        $this->seedTeamMembers($siteKey, [
            [
                'slug' => 'advisory-director',
                'name' => 'Advisory Director',
                'position' => 'Business Advisory Lead',
                'bio' => 'Supports business owners with cash flow, reporting, strategy and practical decision-making.',
            ],
            [
                'slug' => 'tax-advisory-manager',
                'name' => 'Tax Advisory Manager',
                'position' => 'Tax Advisory',
                'bio' => 'Assists growing businesses with proactive tax planning and compliance coordination.',
            ],
            [
                'slug' => 'virtual-cfo-consultant',
                'name' => 'Virtual CFO Consultant',
                'position' => 'Virtual CFO Services',
                'bio' => 'Helps owners improve management reporting, forecasting and monthly finance routines.',
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'advisory@canberragroup.com.au',
            'contact_phone' => '(02) 6300 0003',
            'office_address' => 'Canberra ACT, Australia',
        ]);
    }
}
