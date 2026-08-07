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

                'slug' => 'first-home-buyer-loans',

                'title' => 'First Home Buyer Loans',

                'short_description' => 'Guidance for Australians buying their first home, including deposit and grant awareness.',

                'full_description' => "Buying your first home is a major milestone. Our brokers help you understand deposit requirements, lender criteria, and government schemes that may apply to your situation.\n\nWe explain pre-approval, auction preparation, and settlement timelines in plain language — so you can move forward with confidence.\n\nLending outcomes depend on lender assessment and your personal circumstances.",

                'icon' => 'home',

            ],

            [

                'slug' => 'refinancing',

                'title' => 'Refinancing',

                'short_description' => 'Review your existing loan for potential rate savings, better features or equity access.',

                'full_description' => "If your loan no longer suits your needs, refinancing may help you access a more competitive rate, consolidate debt, or unlock equity for renovations or investment.\n\nWe compare lenders, assess break costs where relevant, and explain the trade-offs clearly before you proceed.\n\nRefinancing is subject to lender criteria and may involve fees.",

                'icon' => 'refresh',

            ],

            [

                'slug' => 'investment-property-loans',

                'title' => 'Investment Property Loans',

                'short_description' => 'Structured finance for residential investment properties across Australia.',

                'full_description' => "We assist investors with loan structures that align to portfolio goals — including interest-only options, offset strategies, and lender policies for multiple properties.\n\nOur brokers help you understand serviceability, rental income treatment, and documentation requirements.\n\nAll investment lending is subject to lender assessment.",

                'icon' => 'building',

            ],

            [

                'slug' => 'construction-loans',

                'title' => 'Construction Loans',

                'short_description' => 'Progress-draw finance for building a new home or major renovation project.',

                'full_description' => "Construction loans work differently to standard home loans. We help you understand progress payment schedules, builder requirements, and lender valuation processes.\n\nWe coordinate with your builder timeline and keep you informed at each drawdown stage.\n\nApproval depends on builder credentials, plans, and lender policies.",

                'icon' => 'hammer',

            ],

            [

                'slug' => 'self-employed-home-loans',

                'title' => 'Self-Employed Home Loans',

                'short_description' => 'Home loan solutions for business owners, contractors and variable income earners.',

                'full_description' => "Self-employed borrowers often face additional documentation requirements. We identify lenders comfortable with your income structure and help prepare tax returns, BAS statements, and business financials.\n\nWe explain how lenders assess affordability for variable income and trading entities.\n\nDocumentation requirements vary by lender.",

                'icon' => 'briefcase',

            ],

            [

                'slug' => 'low-deposit-home-loans',

                'title' => 'Low Deposit Home Loans',

                'short_description' => 'Options for buyers with smaller deposits, including LMI considerations.',

                'full_description' => "A smaller deposit may still allow you to enter the property market, depending on lender policy and your profile. We explain Lenders Mortgage Insurance (LMI), family guarantee options, and eligibility for low-deposit products.\n\nWe help you weigh the long-term cost of LMI against your property goals.\n\nLow deposit lending is subject to stricter assessment criteria.",

                'icon' => 'percent',

            ],

            [

                'slug' => 'debt-consolidation',

                'title' => 'Debt Consolidation',

                'short_description' => 'Combine eligible debts into your home loan structure where appropriate.',

                'full_description' => "Consolidating debts into a home loan may reduce overall repayments, but extending short-term debt over a longer home loan term can increase total interest paid.\n\nWe model scenarios and explain the implications so you can make an informed decision.\n\nConsolidation suitability depends on equity, lender policy, and your financial position.",

                'icon' => 'layers',

            ],

        ]);



        $this->seedFaqs($siteKey, [

            [

                'question' => 'How much deposit do I need for a home loan?',

                'answer' => 'Deposit requirements vary by lender, loan type and your circumstances. Some buyers may qualify from 5–10% with LMI, subject to eligibility. Speak with a broker for guidance specific to your situation.',

            ],

            [

                'question' => 'Do you charge brokerage fees?',

                'answer' => 'In most cases our service is paid by the lender on settlement. Any fees payable by you will be disclosed upfront before you proceed.',

            ],

            [

                'question' => 'How long does loan approval take?',

                'answer' => 'Timelines vary by lender and application complexity. Pre-approval may take a few days; full approval depends on valuation, documentation and lender queues.',

            ],

            [

                'question' => 'Can you help with investment property loans?',

                'answer' => 'Yes. We structure investment loans with appropriate LVR, repayment type and offset features aligned to your portfolio strategy.',

            ],

            [

                'question' => 'Are calculator results a loan offer?',

                'answer' => 'No. Calculator results are estimates only and are not financial advice or a lending offer. A broker can provide personalised guidance based on your full circumstances.',

            ],

        ]);



        $this->seedTestimonials($siteKey, [

            [

                'name' => 'Emily Chen',

                'position' => 'First Home Buyer',

                'review' => 'CBR Home Loan made our first purchase straightforward. They explained every step clearly without any pressure.',

                'rating' => 5,

            ],

            [

                'name' => 'Mark Thompson',

                'position' => 'Property Investor',

                'review' => 'Professional, responsive and thorough. They found a lender that suited our investment structure.',

                'rating' => 5,

            ],

            [

                'name' => 'Sarah Nguyen',

                'position' => 'Refinance Client',

                'review' => 'The refinance review saved us time and helped us understand our options before switching lenders.',

                'rating' => 5,

            ],

        ]);



        $this->seedTeamMembers($siteKey, [

            [

                'slug' => 'james-mitchell',

                'name' => 'James Mitchell',

                'position' => 'Senior Mortgage Broker',

                'bio' => 'James specialises in first home buyer and owner-occupier finance across the ACT and NSW.',

            ],

            [

                'slug' => 'lisa-park',

                'name' => 'Lisa Park',

                'position' => 'Mortgage Broker',

                'bio' => 'Lisa supports investors and refinancers with structured lending strategies.',

            ],

        ]);



        $this->seedArticles($siteKey, [

            [

                'slug' => 'first-home-buyer-checklist',

                'title' => 'First Home Buyer Checklist for 2026',

                'excerpt' => 'Key steps to prepare for your first home purchase in Australia.',

                'category' => 'first-home-buyers',

                'content' => '<p>Preparing to buy your first home involves saving a deposit, understanding borrowing capacity, and gathering documentation. Start with a broker conversation to clarify your options before making offers.</p><p>Consider government schemes, stamp duty concessions, and lender pre-approval timelines as part of your plan.</p>',

            ],

            [

                'slug' => 'when-to-refinance',

                'title' => 'When Does Refinancing Make Sense?',

                'excerpt' => 'Signs it may be time to review your existing home loan.',

                'category' => 'refinancing',

                'content' => '<p>Refinancing may be worth exploring if your fixed rate is ending, your loan no longer suits your goals, or you want to access equity. Compare break costs, fees and long-term savings with a broker before switching.</p>',

            ],

            [

                'slug' => 'understanding-lmi',

                'title' => 'Understanding Lenders Mortgage Insurance',

                'excerpt' => 'What LMI is and when it may apply to your loan.',

                'category' => 'guides',

                'content' => '<p>LMI protects the lender—not the borrower—when your deposit is below a certain threshold. It can help you buy sooner, but adds to your overall borrowing cost. A broker can explain whether LMI or alternative structures suit your situation.</p>',

            ],

        ]);



        $this->seedSettings($siteKey, [

            'contact_email' => 'admin@cbrhomeloans.com.au',

            'contact_phone' => '+61 2 6200 0002',

            'office_address' => 'Level 4, 12 Mort St, Canberra ACT 2600',

        ]);

    }

}

