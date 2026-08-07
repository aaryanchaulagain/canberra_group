<?php

/**
 * Content configuration for CBR Asset Finance (site_key: cbr-advisory).
 * Licence / accreditation details should be completed before production.
 */
return [

    'compliance' => [
        'licence_placeholder' => true,
        'disclaimer' => 'The information on this website is general in nature and does not consider your personal circumstances. It is not personal financial product advice. Speak with a qualified adviser, accountant or tax adviser before making decisions. Availability of finance depends on your circumstances and lender criteria. Approval is not guaranteed.',
    ],

    /*
    | Set CBR_ASSET_FINANCE_CEO_NAME and place a portrait at the image path when ready.
    | Do not invent names, qualifications or licence details.
    */
    'ceo' => [
        'name' => env('CBR_ASSET_FINANCE_CEO_NAME'),
        'title' => 'Chief Executive Officer',
        'image' => 'images/cbr-advisory/about/ceo.jpg',
        'quote' => 'Asset finance isn\'t simply about funding a vehicle or piece of equipment. It\'s about understanding what that asset will enable a business to achieve.',
    ],

    'trust_strip' => [
        'Finance for New & Used Assets',
        'Solutions Across Multiple Industries',
        'Business-Focused Lending Options',
        'Personal Service From Finance Specialists',
    ],

    'nav_service_groups' => [
        [
            'label' => 'Vehicle Finance',
            'items' => [
                ['slug' => 'vehicle-finance', 'title' => 'Vehicle Finance', 'description' => 'Cars, utes, vans and eligible business vehicles'],
                ['slug' => 'commercial-vehicle-finance', 'title' => 'Commercial Vehicle Finance', 'description' => 'Commercial vans, fleet vehicles and specialised business transport'],
                ['slug' => 'truck-finance', 'title' => 'Truck Finance', 'description' => 'Trucks, prime movers, rigid trucks and trailers'],
            ],
        ],
        [
            'label' => 'Equipment & Machinery',
            'items' => [
                ['slug' => 'equipment-finance', 'title' => 'Equipment Finance', 'description' => 'Business and specialist equipment'],
                ['slug' => 'machinery-finance', 'title' => 'Machinery Finance', 'description' => 'Construction, manufacturing and industrial machinery'],
                ['slug' => 'construction-equipment-finance', 'title' => 'Construction Equipment Finance', 'description' => 'Excavators, loaders, skid steers and other site equipment'],
                ['slug' => 'agricultural-equipment-finance', 'title' => 'Agricultural Equipment Finance', 'description' => 'Tractors, implements and productive agricultural assets'],
            ],
        ],
        [
            'label' => 'Specialised Finance',
            'items' => [
                ['slug' => 'medical-equipment-finance', 'title' => 'Medical Equipment Finance', 'description' => 'Medical, dental and allied-health equipment'],
                ['slug' => 'technology-equipment-finance', 'title' => 'Technology & Office Equipment Finance', 'description' => 'IT, communications and professional equipment'],
                ['slug' => 'asset-refinance', 'title' => 'Asset Refinance', 'description' => 'Explore refinancing options for eligible existing assets'],
                ['slug' => 'new-used-asset-finance', 'title' => 'New & Used Asset Finance', 'description' => 'Finance options for eligible new and used assets'],
            ],
        ],
    ],

    'related_services' => [
        'vehicle-finance' => ['commercial-vehicle-finance', 'truck-finance', 'equipment-finance'],
        'commercial-vehicle-finance' => ['vehicle-finance', 'truck-finance', 'asset-refinance'],
        'truck-finance' => ['commercial-vehicle-finance', 'vehicle-finance', 'equipment-finance'],
        'equipment-finance' => ['machinery-finance', 'technology-equipment-finance', 'construction-equipment-finance'],
        'machinery-finance' => ['construction-equipment-finance', 'equipment-finance', 'agricultural-equipment-finance'],
        'construction-equipment-finance' => ['machinery-finance', 'equipment-finance', 'truck-finance'],
        'agricultural-equipment-finance' => ['machinery-finance', 'equipment-finance', 'vehicle-finance'],
        'medical-equipment-finance' => ['technology-equipment-finance', 'equipment-finance', 'new-used-asset-finance'],
        'technology-equipment-finance' => ['equipment-finance', 'medical-equipment-finance', 'new-used-asset-finance'],
        'new-used-asset-finance' => ['vehicle-finance', 'equipment-finance', 'asset-refinance'],
        'asset-refinance' => ['new-used-asset-finance', 'vehicle-finance', 'equipment-finance'],
        'business-asset-finance' => ['vehicle-finance', 'equipment-finance', 'machinery-finance'],
    ],

    'services_page_faqs' => [
        [
            'q' => 'What is asset finance?',
            'a' => 'Asset finance is a broad term for finance arrangements used to acquire eligible vehicles, equipment, machinery and other business assets.',
        ],
        [
            'q' => 'What types of assets can be financed?',
            'a' => 'Depending on lender criteria and your circumstances, finance may be available for vehicles, trucks, equipment, machinery and a range of specialist business assets.',
        ],
        [
            'q' => 'Can used assets be financed?',
            'a' => 'Eligible used assets may be financeable depending on factors such as age, condition, asset type and lender requirements.',
        ],
        [
            'q' => 'Can I finance multiple business vehicles?',
            'a' => 'This may be possible depending on your business requirements, financial circumstances and lender assessment.',
        ],
        [
            'q' => 'Can new businesses apply for asset finance?',
            'a' => 'Available options depend on the business circumstances, asset and lender criteria. Speak with the team about your situation.',
        ],
        [
            'q' => 'How much can I borrow?',
            'a' => 'Available funding depends on your circumstances, the asset, the transaction and lender assessment.',
        ],
    ],

    'featured_solutions' => [
        [
            'slug' => 'vehicle-finance',
            'title' => 'Vehicle Finance',
            'summary' => 'Finance options for cars, utes, vans, SUVs and commercial vehicles used by Australian businesses.',
            'assets' => ['Cars', 'Utes', 'Vans', 'SUVs', 'Light commercial vehicles'],
            'cta' => 'Explore Vehicle Finance',
        ],
        [
            'slug' => 'equipment-finance',
            'title' => 'Equipment Finance',
            'summary' => 'For equipment used across professional, trade and commercial operations.',
            'assets' => ['Trade equipment', 'Hospitality equipment', 'Office systems', 'Specialist tools'],
            'cta' => 'Explore Equipment Finance',
        ],
        [
            'slug' => 'machinery-finance',
            'title' => 'Machinery Finance',
            'summary' => 'For excavators, loaders, forklifts, manufacturing machinery and specialist assets.',
            'assets' => ['Excavators', 'Loaders', 'Forklifts', 'Manufacturing machinery'],
            'cta' => 'Explore Machinery Finance',
        ],
        [
            'slug' => 'truck-finance',
            'title' => 'Truck & Commercial Vehicle Finance',
            'summary' => 'For trucks, trailers, delivery vehicles and commercial fleets.',
            'assets' => ['Trucks', 'Trailers', 'Delivery vehicles', 'Fleet vehicles'],
            'cta' => 'Explore Truck Finance',
        ],
        [
            'slug' => 'medical-equipment-finance',
            'title' => 'Medical Equipment Finance',
            'summary' => 'For medical, dental and allied-health practices investing in specialist equipment.',
            'assets' => ['Medical practices', 'Dental practices', 'Allied health', 'Specialist equipment'],
            'cta' => 'Explore Medical Finance',
        ],
        [
            'slug' => 'technology-equipment-finance',
            'title' => 'Technology & Office Equipment',
            'summary' => 'For computers, communications equipment, office technology and specialist business systems.',
            'assets' => ['Computers', 'Communications', 'Office technology', 'Business systems'],
            'cta' => 'Explore Technology Finance',
        ],
    ],

    'asset_categories' => [
        'Cars & Utes',
        'Trucks',
        'Trailers',
        'Vans',
        'Construction Machinery',
        'Earthmoving Equipment',
        'Agricultural Machinery',
        'Manufacturing Equipment',
        'Medical Equipment',
        'Dental Equipment',
        'IT & Technology',
        'Office Equipment',
        'Hospitality Equipment',
        'Trade Equipment',
        'Material Handling Equipment',
        'Specialised Business Assets',
    ],

    'industries' => [
        [
            'title' => 'Construction & Civil',
            'summary' => 'Finance vehicles and equipment such as excavators, loaders, skid steers and other machinery required for projects.',
        ],
        [
            'title' => 'Transport & Logistics',
            'summary' => 'Finance trucks, trailers, vans and other commercial fleet assets that keep goods and services moving.',
        ],
        [
            'title' => 'Trades & Services',
            'summary' => 'Support utes, tools, plant and equipment used by trade and service businesses.',
        ],
        [
            'title' => 'Agriculture',
            'summary' => 'Finance tractors, implements, vehicles and other productive agricultural assets.',
        ],
        [
            'title' => 'Healthcare',
            'summary' => 'Funding options for specialist medical, dental and allied-health equipment.',
        ],
        [
            'title' => 'Professional Services',
            'summary' => 'Finance vehicles, technology and office assets that support client-facing professional teams.',
        ],
        [
            'title' => 'Manufacturing',
            'summary' => 'Explore finance for production machinery, material handling and plant upgrades.',
        ],
        [
            'title' => 'Hospitality',
            'summary' => 'Finance kitchen, fit-out and operational equipment for hospitality businesses.',
        ],
        [
            'title' => 'Retail',
            'summary' => 'Support fit-out, vehicles and equipment used in retail operations.',
        ],
        [
            'title' => 'Property & Maintenance',
            'summary' => 'Finance vehicles and equipment used in property management and maintenance work.',
        ],
        [
            'title' => 'Mining Support',
            'summary' => 'Explore finance for eligible support vehicles, plant and specialised equipment.',
        ],
        [
            'title' => 'Small & Medium Business',
            'summary' => 'Practical asset finance conversations for SME owners investing in growth assets.',
        ],
    ],

    'process_steps' => [
        [
            'step' => '01',
            'title' => 'Tell Us What You Need',
            'text' => 'Share the asset you want to finance, your business context and preferred timing.',
        ],
        [
            'step' => '02',
            'title' => 'Explore Finance Options',
            'text' => 'We discuss suitable finance pathways appropriate to your circumstances and the asset.',
        ],
        [
            'step' => '03',
            'title' => 'Application & Assessment',
            'text' => 'Relevant information is prepared and assessed according to lender criteria.',
        ],
        [
            'step' => '04',
            'title' => 'Approval & Settlement',
            'text' => 'If approved, documentation is completed so you can move forward with acquiring the asset.',
        ],
    ],

    'finance_structures' => [
        [
            'title' => 'Chattel Mortgage',
            'text' => 'A common structure for business asset purchases. Depending on your circumstances and the lender, different chattel mortgage arrangements may be available.',
        ],
        [
            'title' => 'Finance Lease',
            'text' => 'A lease-style arrangement that may suit businesses preferring to use an asset over a defined term. Availability depends on lender criteria and your situation.',
        ],
        [
            'title' => 'Hire Purchase',
            'text' => 'An arrangement where ownership typically transfers after agreed payments are completed, subject to the contract terms.',
        ],
        [
            'title' => 'Equipment Loan',
            'text' => 'A loan structure that may be used to fund eligible equipment purchases, depending on the asset and lender assessment.',
        ],
        [
            'title' => 'Asset Refinance',
            'text' => 'Some businesses explore refinancing eligible existing assets to restructure finance or support broader funding requirements. Outcomes are not guaranteed.',
        ],
    ],

    'why_choose' => [
        [
            'title' => 'Business-Focused Approach',
            'text' => 'We take the time to understand the asset and the commercial purpose behind the purchase.',
        ],
        [
            'title' => 'Clear Communication',
            'text' => 'Finance terms and options are explained in straightforward language.',
        ],
        [
            'title' => 'Wide Range of Asset Types',
            'text' => 'From vehicles to specialist machinery and equipment.',
        ],
        [
            'title' => 'Personal Service',
            'text' => 'Deal with people rather than navigating the process alone.',
        ],
        [
            'title' => 'Part of Canberra Financial Group',
            'text' => 'Access a broader group specialising across finance and accounting-related services.',
        ],
    ],

    'why_choose_faqs' => [
        [
            'q' => 'Why should I use CBR Asset Finance?',
            'a' => 'Our approach focuses on understanding your requirements, explaining relevant information clearly and providing personal support throughout your finance enquiry.',
        ],
        [
            'q' => 'What types of assets can you help finance?',
            'a' => 'Depending on eligibility and lender criteria, finance may be available for vehicles, trucks, equipment, machinery and various specialist business assets.',
        ],
        [
            'q' => 'Do you only work with large businesses?',
            'a' => 'No. Asset finance enquiries may come from businesses of different sizes. Available finance options depend on individual circumstances and lender assessment.',
        ],
        [
            'q' => 'Can you help me understand different finance structures?',
            'a' => 'We can discuss relevant finance options and explain important terms. Tax treatment and accounting advice should be discussed with your accountant or tax adviser.',
        ],
        [
            'q' => 'Can you guarantee finance approval?',
            'a' => 'No. Approval depends on the applicant\'s circumstances, the asset and relevant lender criteria.',
        ],
    ],

    'resource_nav' => [
        ['label' => 'All Resources', 'value' => ''],
        ['label' => 'Vehicle Finance', 'value' => 'vehicles'],
        ['label' => 'Equipment Finance', 'value' => 'equipment'],
        ['label' => 'Machinery Finance', 'value' => 'machinery'],
        ['label' => 'Truck Finance', 'value' => 'trucks'],
        ['label' => 'Business Finance', 'value' => 'business'],
        ['label' => 'Finance Guides', 'value' => 'guides'],
        ['label' => 'Business Insights', 'value' => 'insights'],
    ],

    'resource_topics' => [
        ['label' => 'Vehicle Finance', 'href' => 'services.show', 'params' => ['service' => 'vehicle-finance']],
        ['label' => 'Equipment Finance', 'href' => 'services.show', 'params' => ['service' => 'equipment-finance']],
        ['label' => 'Machinery Finance', 'href' => 'services.show', 'params' => ['service' => 'machinery-finance']],
        ['label' => 'Truck Finance', 'href' => 'services.show', 'params' => ['service' => 'truck-finance']],
        ['label' => 'New & Used Assets', 'href' => 'services.show', 'params' => ['service' => 'new-used-asset-finance']],
        ['label' => 'Asset Refinance', 'href' => 'services.show', 'params' => ['service' => 'asset-refinance']],
        ['label' => 'Finance Structures', 'href' => 'resources', 'params' => ['category' => 'structures']],
        ['label' => 'Business Growth', 'href' => 'resources', 'params' => ['category' => 'business']],
    ],

    'article_related_services' => [
        'guides' => ['vehicle-finance', 'equipment-finance', 'machinery-finance'],
        'structures' => ['new-used-asset-finance', 'asset-refinance', 'equipment-finance'],
        'equipment' => ['equipment-finance', 'machinery-finance', 'technology-equipment-finance'],
        'vehicles' => ['vehicle-finance', 'commercial-vehicle-finance', 'truck-finance'],
        'trucks' => ['truck-finance', 'commercial-vehicle-finance', 'vehicle-finance'],
        'machinery' => ['machinery-finance', 'construction-equipment-finance', 'equipment-finance'],
        'business' => ['vehicle-finance', 'equipment-finance', 'new-used-asset-finance'],
        'insights' => ['vehicle-finance', 'equipment-finance', 'machinery-finance'],
    ],

    'contact_faqs' => [
        [
            'q' => 'Do I need to know which finance product I want?',
            'a' => 'No. You can start by telling us what you\'re planning to purchase and what you\'re looking to achieve.',
        ],
        [
            'q' => 'What information should I provide?',
            'a' => 'Provide whatever information you already have about the asset and your finance requirements. Additional information may be requested depending on your enquiry.',
        ],
        [
            'q' => 'Can I contact you before choosing an asset?',
            'a' => 'Yes. You can discuss your general requirements even if you have not finalised the exact asset.',
        ],
        [
            'q' => 'Can I enquire about a used asset?',
            'a' => 'Yes. Finance may be available for eligible used assets depending on the asset and lender criteria.',
        ],
        [
            'q' => 'Does submitting an enquiry guarantee finance approval?',
            'a' => 'No. Finance approval depends on your circumstances, the asset and relevant lender requirements.',
        ],
    ],

    'contact_help_topics' => [
        'Vehicle Finance',
        'Truck Finance',
        'Equipment Finance',
        'Machinery Finance',
        'Construction Equipment',
        'Medical Equipment',
        'Agricultural Equipment',
        'Technology',
        'Asset Refinance',
        'Other Asset Finance',
    ],

    'contact_asset_types' => [
        'Vehicle',
        'Commercial Vehicle',
        'Truck',
        'Trailer',
        'Equipment',
        'Machinery',
        'Construction Equipment',
        'Agricultural Equipment',
        'Medical Equipment',
        'Technology / Office Equipment',
        'Other',
    ],

    'quote_asset_types' => [
        'Vehicle',
        'Commercial Vehicle',
        'Truck',
        'Machinery',
        'Equipment',
        'Construction Equipment',
        'Agricultural Equipment',
        'Medical Equipment',
        'Technology Equipment',
        'Other',
    ],

    'service_guides' => require __DIR__.'/cbr-asset-finance-service-guides.php',

];
