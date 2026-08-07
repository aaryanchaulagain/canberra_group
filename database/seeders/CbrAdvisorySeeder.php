<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Database\Seeders\Concerns\SeedsSiteContent;
use Illuminate\Database\Seeder;

class CbrAdvisorySeeder extends Seeder
{
    use SeedsSiteContent;

    public function run(): void
    {
        $siteKey = 'cbr-advisory';

        Service::query()->where('site_key', $siteKey)->delete();
        Article::query()->where('site_key', $siteKey)->delete();
        Faq::query()->where('site_key', $siteKey)->delete();
        Testimonial::query()->where('site_key', $siteKey)->delete();
        TeamMember::query()->where('site_key', $siteKey)->delete();

        $this->seedServices($siteKey, [
            [
                'slug' => 'vehicle-finance',
                'title' => 'Vehicle Finance',
                'short_description' => 'Explore finance options for cars, utes, vans and other vehicles used by Australian businesses.',
                'full_description' => 'Business vehicle finance can help you acquire cars, utes, vans, SUVs and selected commercial vehicles. Depending on your circumstances and the lender, different structures may be available for new and eligible used vehicles.',
                'icon' => 'default',
            ],
            [
                'slug' => 'commercial-vehicle-finance',
                'title' => 'Commercial Vehicle Finance',
                'short_description' => 'Finance conversations for light commercial vehicles, vans, utes and selected fleet assets.',
                'full_description' => 'Commercial vehicle finance focuses on assets used in trade, service and delivery operations. Suitability depends on the asset, your circumstances and lender criteria.',
                'icon' => 'default',
            ],
            [
                'slug' => 'truck-finance',
                'title' => 'Truck Finance',
                'short_description' => 'Explore finance for trucks, trailers, delivery vehicles and commercial fleets.',
                'full_description' => 'Truck and commercial vehicle finance may assist transport, logistics and delivery businesses acquiring prime movers, rigid trucks, trailers and related assets, subject to eligibility.',
                'icon' => 'default',
            ],
            [
                'slug' => 'equipment-finance',
                'title' => 'Equipment Finance',
                'short_description' => 'Finance the equipment your business depends on across trade, hospitality, office and specialist operations.',
                'full_description' => 'Equipment finance can support purchases of trade tools, hospitality plant, office systems and specialist business equipment. Available options depend on the asset and lender assessment.',
                'icon' => 'briefcase',
            ],
            [
                'slug' => 'machinery-finance',
                'title' => 'Machinery Finance',
                'short_description' => 'Machinery finance for excavators, loaders, forklifts, manufacturing plant and specialist industrial assets.',
                'full_description' => 'Machinery finance helps businesses explore funding for heavy and specialised machinery used in construction, manufacturing and industrial settings. Approval is not guaranteed.',
                'icon' => 'building',
            ],
            [
                'slug' => 'construction-equipment-finance',
                'title' => 'Construction Equipment Finance',
                'short_description' => 'Finance excavators, loaders, skid steers and other construction plant for project work.',
                'full_description' => 'Construction equipment finance supports builders and civil contractors investing in site plant and machinery. Suitability depends on asset details, utilisation and lender criteria.',
                'icon' => 'building',
            ],
            [
                'slug' => 'medical-equipment-finance',
                'title' => 'Medical Equipment Finance',
                'short_description' => 'Funding options for medical, dental and allied-health equipment.',
                'full_description' => 'Medical equipment finance can help practices explore funding for specialist clinical, dental and allied-health equipment. Requirements vary by lender and asset type.',
                'icon' => 'check',
            ],
            [
                'slug' => 'technology-equipment-finance',
                'title' => 'Technology & Office Equipment Finance',
                'short_description' => 'Finance computers, communications equipment, office technology and specialist business systems.',
                'full_description' => 'Technology and office equipment finance may suit businesses upgrading computers, communications platforms and specialist systems. Discuss what is included in your proposed purchase.',
                'icon' => 'document',
            ],
            [
                'slug' => 'agricultural-equipment-finance',
                'title' => 'Agricultural Equipment Finance',
                'short_description' => 'Finance tractors, implements, vehicles and other productive agricultural assets.',
                'full_description' => 'Agricultural equipment finance supports primary producers and rural businesses exploring funding for productive farm assets. Seasonal cash flow and asset condition may be relevant.',
                'icon' => 'trending',
            ],
            [
                'slug' => 'business-asset-finance',
                'title' => 'Business Asset Finance',
                'short_description' => 'Structured finance conversations for vehicles, equipment, machinery and other eligible business assets.',
                'full_description' => 'Business asset finance is a broad pathway for acquiring eligible assets that support operations and growth. The appropriate structure depends on your circumstances and lender criteria.',
                'icon' => 'chart',
            ],
            [
                'slug' => 'asset-refinance',
                'title' => 'Asset Refinance',
                'short_description' => 'Explore refinancing eligible existing assets to restructure finance or support broader funding requirements.',
                'full_description' => 'Some businesses explore refinancing eligible financed assets. Refinancing does not guarantee savings. Break costs, residual positions and lender criteria all matter.',
                'icon' => 'search',
            ],
            [
                'slug' => 'new-used-asset-finance',
                'title' => 'New & Used Asset Finance',
                'short_description' => 'Finance conversations for eligible new and used vehicles, equipment and machinery.',
                'full_description' => 'Asset finance may be available for both new and eligible used assets. The appropriate pathway can depend on age, condition, valuation and lender requirements.',
                'icon' => 'default',
            ],
        ]);

        $this->seedArticles($siteKey, [
            [
                'slug' => 'what-is-asset-finance',
                'title' => 'What Is Asset Finance and How Does It Work?',
                'excerpt' => 'A straightforward guide to how asset finance may be used to purchase eligible vehicles, machinery and equipment for a business.',
                'content' => '<p>Asset finance is a broad term for finance arrangements used to acquire vehicles, machinery, equipment and other eligible assets.</p><p>Depending on your circumstances and the lender, different structures may be available. Speak with a finance specialist and your accountant before making decisions.</p><h2>What asset finance means</h2><p>In practical terms, asset finance can help a business acquire an eligible asset without necessarily paying the full purchase price upfront. Available options depend on the asset, your circumstances and lender criteria.</p><h2>Common asset types</h2><p>Businesses may explore finance for vehicles, trucks, equipment, machinery and a range of specialist assets, subject to eligibility.</p><h2>Important considerations</h2><p>Before applying, consider how the asset will be used, your preferred timing, cash flow and any information that may be requested during assessment. Approval is not guaranteed.</p>',
                'category' => 'guides',
                'meta_description' => 'Learn what asset finance is and how Australian businesses may use it for vehicles, equipment and machinery.',
                'is_featured' => true,
            ],
            [
                'slug' => 'chattel-mortgage-vs-finance-lease',
                'title' => 'Chattel Mortgage vs Finance Lease: What\'s the Difference?',
                'excerpt' => 'Understand some of the general differences between common asset finance structures and why professional advice may be important.',
                'content' => '<p>Chattel mortgage and finance lease are common terms in asset finance conversations. Availability and features depend on the lender and your circumstances.</p><p>This article is educational only. Tax treatment depends on individual circumstances. Speak with your accountant or tax adviser regarding tax implications.</p>',
                'category' => 'structures',
                'meta_description' => 'Educational overview of chattel mortgage and finance lease concepts for Australian businesses.',
            ],
            [
                'slug' => 'can-you-finance-used-business-equipment',
                'title' => 'Can You Finance Used Business Equipment?',
                'excerpt' => 'Eligible used equipment may be financeable, but factors such as age, condition and lender requirements can influence available options.',
                'content' => '<p>Many businesses consider used equipment to manage cost and lead times. Eligible used equipment may be financeable, but criteria can be stricter than for new assets.</p><p>Discuss the asset details early so suitable options can be explored. Outcomes depend on lender criteria and your circumstances.</p>',
                'category' => 'equipment',
                'meta_description' => 'Understand how used business equipment finance may work, subject to lender criteria.',
            ],
            [
                'slug' => 'before-financing-a-business-vehicle',
                'title' => 'What to Consider Before Financing a Business Vehicle',
                'excerpt' => 'From choosing the right vehicle to understanding your business requirements, here are important points to consider before exploring vehicle finance.',
                'content' => '<p>Before financing a business vehicle, consider intended use, running costs, deposit capacity, term length and how the asset supports revenue.</p><p>Also confirm whether you are purchasing from a dealer or private seller, as pathways can differ. Approval depends on your circumstances and lender assessment.</p>',
                'category' => 'vehicles',
                'meta_description' => 'Key considerations before financing a business vehicle in Australia.',
            ],
            [
                'slug' => 'equipment-finance-guide-australian-businesses',
                'title' => 'A Guide to Equipment Finance for Australian Businesses',
                'excerpt' => 'Learn how businesses may use equipment finance when purchasing tools, technology and other assets required for day-to-day operations.',
                'content' => '<p>Equipment finance can help businesses acquire assets that support day-to-day operations. The right conversation starts with the asset, supplier, timing and commercial purpose.</p><p>Approval depends on your circumstances and lender assessment.</p>',
                'category' => 'equipment',
                'meta_description' => 'Equipment finance guide for Australian businesses exploring funding for operational assets.',
            ],
            [
                'slug' => 'understanding-truck-finance',
                'title' => 'Understanding Truck Finance for Australian Businesses',
                'excerpt' => 'An introduction to financing trucks, trailers and commercial transport assets for businesses operating across Australia.',
                'content' => '<p>Truck finance conversations often cover prime movers, rigid trucks, trailers and delivery assets. Specification, age and utilisation can influence available options.</p><p>This guide is general information only and does not guarantee any finance outcome.</p>',
                'category' => 'trucks',
                'meta_description' => 'Educational overview of truck finance for Australian transport and logistics businesses.',
            ],
            [
                'slug' => 'asset-finance-and-business-expansion',
                'title' => 'How Asset Finance Can Support Business Expansion',
                'excerpt' => 'Explore how investing in vehicles, equipment or machinery may help increase business capacity and support future growth.',
                'content' => '<p>Expansion often requires productive assets. Asset finance may help preserve working capital compared with paying outright, depending on circumstances.</p><p>Always weigh repayments, utilisation and cash flow carefully and seek professional advice where needed.</p>',
                'category' => 'business',
                'meta_description' => 'How asset finance may support business expansion when acquiring productive assets.',
            ],
            [
                'slug' => 'questions-before-financing-machinery',
                'title' => 'Questions to Ask Before Financing Business Machinery',
                'excerpt' => 'Purchasing machinery can be a significant investment. Explore the questions worth considering before arranging finance.',
                'content' => '<p>Ask about utilisation, maintenance, residual expectations, supplier warranties and how the machine supports revenue.</p><p>Specialised machinery may require additional assessment. Approval is not guaranteed.</p>',
                'category' => 'machinery',
                'meta_description' => 'Questions to ask before financing machinery for an Australian business.',
            ],
            [
                'slug' => 'new-vs-used-equipment',
                'title' => 'New vs Used Equipment: What Should a Business Consider?',
                'excerpt' => 'Compare practical considerations such as purchase price, condition, warranty, useful life and finance eligibility.',
                'content' => '<p>New equipment may offer warranty and longer useful life. Used equipment may reduce upfront cost but can have tighter finance criteria.</p><p>Compare total cost of ownership, downtime risk and lender requirements before deciding.</p>',
                'category' => 'equipment',
                'meta_description' => 'Compare new and used equipment considerations for Australian businesses.',
            ],
            [
                'slug' => 'documents-for-asset-finance',
                'title' => 'What Documents May Be Required for Asset Finance?',
                'excerpt' => 'Learn about the types of information that may be requested when making an asset finance enquiry.',
                'content' => '<p>Typical information can include identification, income details, business information and asset details. Requirements vary by lender and application type.</p><p>Providing complete information early can help the process move more smoothly, without guaranteeing approval or timing. Documents may be requested depending on lender and circumstances.</p>',
                'category' => 'guides',
                'meta_description' => 'General guide to documents that may be required for asset finance applications.',
            ],
        ]);

        $this->seedFaqs($siteKey, [
            [
                'question' => 'What is asset finance?',
                'answer' => 'Asset finance is a broad term for finance arrangements used to acquire vehicles, machinery, equipment and other eligible assets.',
            ],
            [
                'question' => 'What types of assets can be financed?',
                'answer' => 'Depending on eligibility and lender criteria, finance may be available for vehicles, trucks, machinery, equipment and various specialised business assets.',
            ],
            [
                'question' => 'Can used equipment be financed?',
                'answer' => 'Eligible used equipment may be financeable depending on factors such as asset type, age, condition and lender requirements.',
            ],
            [
                'question' => 'Can I finance equipment for a new business?',
                'answer' => 'Options can depend on your circumstances, business history, asset and lender criteria. Discuss the situation with the finance team.',
            ],
            [
                'question' => 'How much can I borrow?',
                'answer' => 'Available funding depends on your circumstances, the asset and lender assessment. We do not publish arbitrary minimum or maximum amounts.',
            ],
            [
                'question' => 'Do you offer finance Australia-wide?',
                'answer' => 'We support businesses in Canberra and across Australia, subject to availability and lender criteria.',
            ],
        ]);

        $this->seedSettings($siteKey, [
            'contact_email' => 'admin@cbrhomeloans.com.au',
            'contact_phone' => '(02) 6300 0003',
            'office_address' => 'Canberra ACT, Australia',
        ]);
    }
}
